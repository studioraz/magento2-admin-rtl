<?php

/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

declare(strict_types=1);

namespace SR\AdminRtl\Test\Unit\Plugin\PageBuilder;

use Magento\Framework\Phrase;
use Magento\Framework\Phrase\RendererInterface;
use Magento\PageBuilder\Model\Stage\Config;
use PHPUnit\Framework\TestCase;
use SR\AdminRtl\Plugin\PageBuilder\TranslateLabels;

class TranslateLabelsTest extends TestCase
{
    private RendererInterface $renderer;

    protected function setUp(): void
    {
        $this->renderer = Phrase::getRenderer();
        $translations = $this->createMock(RendererInterface::class);
        $translations->method('render')->willReturnCallback(
            static fn (array $source) => ['Row' => 'שורה', 'Layout' => 'פריסה'][end($source)] ?? end($source)
        );
        Phrase::setRenderer($translations);
    }

    protected function tearDown(): void
    {
        Phrase::setRenderer($this->renderer);
    }

    public function testTranslatesLabelsAndKeepsTheRest(): void
    {
        $config = [
            'menu_sections' => ['layout' => ['label' => 'Layout', 'sortOrder' => '1']],
            'content_types' => [
                'row' => ['name' => 'row', 'label' => 'Row'],
                'custom' => ['name' => 'custom', 'label' => 'Untranslated'],
                'unlabelled' => ['name' => 'unlabelled'],
            ],
            'media_url' => 'Row',
        ];
        $expected = $config;
        $expected['menu_sections']['layout']['label'] = 'פריסה';
        $expected['content_types']['row']['label'] = 'שורה';

        self::assertSame(
            $expected,
            (new TranslateLabels())->afterGetConfig($this->createMock(Config::class), $config)
        );
    }
}
