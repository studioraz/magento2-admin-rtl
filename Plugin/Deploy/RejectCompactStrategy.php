<?php

/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

declare(strict_types=1);

namespace SR\AdminRtl\Plugin\Deploy;

use Magento\Deploy\Package\Package;
use Magento\Deploy\Strategy\CompactDeploy;
use Magento\Framework\App\Area;
use Magento\Framework\Exception\LocalizedException;
use SR\RtlCore\Service\LocaleDirection;

/**
 * The compact strategy shares one CSS file between all locales, so RTL admins would silently get LTR styles.
 */
class RejectCompactStrategy
{
    public function __construct(private readonly LocaleDirection $localeDirection)
    {
    }

    /**
     * @param CompactDeploy $subject
     * @param Package[] $packages
     * @return Package[]
     * @throws LocalizedException
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function afterDeploy(CompactDeploy $subject, array $packages): array
    {
        foreach ($packages as $package) {
            if ($package->getArea() === Area::AREA_ADMINHTML && $this->localeDirection->isRtl($package->getLocale())) {
                throw new LocalizedException(__(
                    'The compact strategy cannot serve RTL admin styles for %1. Deploy adminhtml with quick or standard.',
                    $package->getLocale()
                ));
            }
        }

        return $packages;
    }
}
