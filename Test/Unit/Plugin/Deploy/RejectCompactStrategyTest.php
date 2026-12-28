<?php

/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

declare(strict_types=1);

namespace SR\AdminRtl\Test\Unit\Plugin\Deploy;

use Magento\Deploy\Package\Package;
use Magento\Deploy\Strategy\CompactDeploy;
use Magento\Framework\Exception\LocalizedException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SR\AdminRtl\Plugin\Deploy\RejectCompactStrategy;
use SR\RtlCore\Service\LocaleDirection;

class RejectCompactStrategyTest extends TestCase
{
    #[DataProvider('packages')]
    public function testRejectsOnlyRtlAdminPackages(string $area, string $locale, bool $rejected): void
    {
        $package = $this->createMock(Package::class);
        $package->method('getArea')->willReturn($area);
        $package->method('getLocale')->willReturn($locale);
        $direction = $this->createMock(LocaleDirection::class);
        $direction->method('isRtl')->willReturnCallback(static fn ($value) => $value === 'he_IL');

        if ($rejected) {
            $this->expectException(LocalizedException::class);
        }

        self::assertSame(
            [$package],
            (new RejectCompactStrategy($direction))->afterDeploy($this->createMock(CompactDeploy::class), [$package])
        );
    }

    public static function packages(): array
    {
        return [
            'RTL admin' => ['adminhtml', 'he_IL', true],
            'LTR admin' => ['adminhtml', 'en_US', false],
            'RTL storefront' => ['frontend', 'he_IL', false],
        ];
    }
}
