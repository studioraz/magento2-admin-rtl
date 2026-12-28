<?php

/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

declare(strict_types=1);

namespace SR\AdminRtl\Plugin\PageBuilder;

use Magento\PageBuilder\Model\Stage\Config;

/**
 * Translates the names of Page Builder's content types and menu sections. Page Builder leaves that to the browser, but
 * the names are declared in XML, which is not scanned for the browser's dictionary, so they stay in English.
 */
class TranslateLabels
{
    /**
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function afterGetConfig(Config $subject, array $result): array
    {
        foreach (['menu_sections', 'content_types'] as $group) {
            foreach ($result[$group] ?? [] as $name => $item) {
                if (!empty($item['label'])) {
                    $result[$group][$name]['label'] = (string)__($item['label']);
                }
            }
        }

        return $result;
    }
}
