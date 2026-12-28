<?php

/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

declare(strict_types=1);

namespace SR\AdminRtl\Model\Css;

use Magento\Framework\App\Area;
use Magento\Framework\View\Asset\File\FallbackContext;
use Magento\Framework\View\Asset\PreProcessor\Chain;
use Magento\Framework\View\Asset\PreProcessorInterface;
use SR\RtlCore\Api\CssFlipperInterface;
use SR\RtlCore\Service\LocaleDirection;

/**
 * Mirrors admin CSS while it is published for an RTL locale. The rule lists are extended through di.xml.
 */
class AdminRtlPreProcessor implements PreProcessorInterface
{
    /**
     * @param CssFlipperInterface $flipper
     * @param LocaleDirection $localeDirection
     * @param string[] $excludedPaths Parts of asset paths that are published unchanged
     * @param string[] $ignoredSelectors Regular expressions
     * @param string[] $contentSelectors Regular expressions
     * @param string|null $contentScope
     */
    public function __construct(
        private readonly CssFlipperInterface $flipper,
        private readonly LocaleDirection $localeDirection,
        private readonly array $excludedPaths = [],
        private readonly array $ignoredSelectors = [],
        private readonly array $contentSelectors = [],
        private readonly ?string $contentScope = null
    ) {
    }

    /**
     * @inheritdoc
     */
    public function process(Chain $chain)
    {
        $context = $chain->getAsset()->getContext();

        if (!$context instanceof FallbackContext
            || $context->getAreaCode() !== Area::AREA_ADMINHTML
            || !$this->localeDirection->isRtl((string)$context->getLocale())
            || $this->isExcluded($chain->getTargetAssetPath())
        ) {
            return;
        }

        $chain->setContent($this->flipper->flip(
            (string)$chain->getContent(),
            $this->ignoredSelectors,
            $this->contentSelectors,
            $this->contentScope
        ));
    }

    private function isExcluded(string $path): bool
    {
        foreach ($this->excludedPaths as $excluded) {
            if (str_contains($path, $excluded)) {
                return true;
            }
        }

        return false;
    }
}
