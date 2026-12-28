<?php

/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

declare(strict_types=1);

namespace SR\AdminRtl\Test\Unit\Plugin\View\Result;

use Magento\Framework\App\Request\Http;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\View\Page\Config;
use Magento\Framework\View\Result\Page;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SR\AdminRtl\Plugin\View\Result\AddDirection;
use SR\RtlCore\Service\LocaleDirection;

class AddDirectionTest extends TestCase
{
    #[DataProvider('pages')]
    public function testMarksOnlyRtlPages(bool $isRtl, string $action, bool $marked): void
    {
        $config = $this->createMock(Config::class);
        $config->expects($marked ? self::once() : self::never())->method('setElementAttribute')->with('html', 'dir', 'rtl');
        $config->expects($marked ? self::once() : self::never())->method('addPageAsset');
        $direction = $this->createMock(LocaleDirection::class);
        $direction->method('isRtl')->willReturn($isRtl);
        $request = $this->createMock(Http::class);
        $request->method('getFullActionName')->willReturn($action);

        (new AddDirection($config, $direction, $request))->beforeRenderResult(
            $this->createMock(Page::class),
            $this->createMock(ResponseInterface::class)
        );
    }

    public static function pages(): array
    {
        return [
            'RTL page' => [true, 'sales_order_index', true],
            'LTR page' => [false, 'sales_order_index', false],
            'content renderer' => [true, 'pagebuilder_stage_render', false],
        ];
    }
}
