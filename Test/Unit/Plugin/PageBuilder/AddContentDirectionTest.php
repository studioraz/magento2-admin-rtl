<?php

/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

declare(strict_types=1);

namespace SR\AdminRtl\Test\Unit\Plugin\PageBuilder;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\PageBuilder\Model\Stage\Config;
use Magento\Store\Model\StoreManagerInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SR\AdminRtl\Plugin\PageBuilder\AddContentDirection;
use SR\RtlCore\Service\LocaleDirection;

class AddContentDirectionTest extends TestCase
{
    #[DataProvider('locales')]
    public function testAddsStoreDirectionForRtlAdminsOnly(bool $rtlAdmin, string $storeLocale, array $expected): void
    {
        $direction = $this->createMock(LocaleDirection::class);
        $direction->method('isRtl')->willReturnCallback(
            static fn (?string $locale = null) => $locale === null ? $rtlAdmin : $locale === 'he_IL'
        );
        $scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $scopeConfig->method('getValue')->willReturn($storeLocale);
        $plugin = new AddContentDirection($direction, $this->createMock(StoreManagerInterface::class), $scopeConfig);

        self::assertSame($expected, $plugin->afterGetConfig($this->createMock(Config::class), ['a' => 1]));
    }

    public static function locales(): array
    {
        return [
            'RTL admin, RTL store' => [true, 'he_IL', ['a' => 1, 'content_direction' => 'rtl']],
            'RTL admin, LTR store' => [true, 'en_US', ['a' => 1, 'content_direction' => 'ltr']],
            'LTR admin, RTL store' => [false, 'he_IL', ['a' => 1]],
        ];
    }
}
