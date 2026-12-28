<?php

/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

declare(strict_types=1);

namespace SR\AdminRtl\Test\Unit\Model\Css;

use Magento\Framework\View\Asset\File;
use Magento\Framework\View\Asset\File\FallbackContext;
use Magento\Framework\View\Asset\PreProcessor\Chain;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SR\AdminRtl\Model\Css\AdminRtlPreProcessor;
use SR\RtlCore\Api\CssFlipperInterface;
use SR\RtlCore\Service\LocaleDirection;

class AdminRtlPreProcessorTest extends TestCase
{
    private const PATH = 'adminhtml/a/b/he_IL/css/styles.css';

    #[DataProvider('assets')]
    public function testFlipsOnlyRtlAdminFiles(string $area, string $locale, string $path, bool $flipped): void
    {
        self::assertSame($flipped ? 'flipped' : 'source', $this->process($area, $locale, $path, 'source'));
    }

    private function process(string $area, string $locale, string $path, string $source): string
    {
        $context = $this->createMock(FallbackContext::class);
        $context->method('getAreaCode')->willReturn($area);
        $context->method('getLocale')->willReturn($locale);
        $asset = $this->createMock(File::class);
        $asset->method('getContext')->willReturn($context);
        $asset->method('getContentType')->willReturn('css');
        $asset->method('getPath')->willReturn($path);
        $flipper = $this->createMock(CssFlipperInterface::class);
        $flipper->method('flip')->willReturn('flipped');
        $direction = $this->createMock(LocaleDirection::class);
        $direction->method('isRtl')->willReturnCallback(static fn ($value) => $value === 'he_IL');
        $chain = new Chain($asset, $source, 'css', $path);

        (new AdminRtlPreProcessor($flipper, $direction, ['/hugerte/'], ['x']))->process($chain);

        return $chain->getContent();
    }

    public static function assets(): array
    {
        return [
            'RTL admin' => ['adminhtml', 'he_IL', self::PATH, true],
            'LTR admin' => ['adminhtml', 'en_US', 'adminhtml/a/b/en_US/css/styles.css', false],
            'RTL storefront' => ['frontend', 'he_IL', 'frontend/a/b/he_IL/css/styles.css', false],
            'excluded file' => ['adminhtml', 'he_IL', 'adminhtml/a/b/he_IL/hugerte/skin.css', false],
        ];
    }
}
