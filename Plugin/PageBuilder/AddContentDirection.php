<?php

/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

declare(strict_types=1);

namespace SR\AdminRtl\Plugin\PageBuilder;

use Magento\Directory\Helper\Data;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\PageBuilder\Model\Stage\Config;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;
use SR\RtlCore\Service\LocaleDirection;

/**
 * Tells the Page Builder canvas which way the content runs. Page Builder previews emulate the default store view, so
 * the direction comes from the same place. LTR admins get the configuration unchanged.
 */
class AddContentDirection
{
    public function __construct(
        private readonly LocaleDirection $localeDirection,
        private readonly StoreManagerInterface $storeManager,
        private readonly ScopeConfigInterface $scopeConfig
    ) {
    }

    /**
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function afterGetConfig(Config $subject, array $result): array
    {
        if ($this->localeDirection->isRtl()) {
            $locale = (string)$this->scopeConfig->getValue(
                Data::XML_PATH_DEFAULT_LOCALE,
                ScopeInterface::SCOPE_STORE,
                $this->storeManager->getDefaultStoreView()?->getId()
            );
            $result['content_direction'] = $this->localeDirection->isRtl($locale) ? 'rtl' : 'ltr';
        }

        return $result;
    }
}
