<?php

/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

declare(strict_types=1);

namespace SR\AdminRtl\Plugin\View\Result;

use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\View\Page\Config;
use Magento\Framework\View\Result\Page;
use SR\RtlCore\Service\LocaleDirection;

/**
 * Marks admin pages as RTL just before rendering. LTR pages are left exactly as they are.
 */
class AddDirection
{
    /** This hidden page builds the HTML that Page Builder saves, so it must not depend on the admin's locale. */
    private const CONTENT_RENDERER = 'pagebuilder_stage_render';

    public function __construct(
        private readonly Config $pageConfig,
        private readonly LocaleDirection $localeDirection,
        private readonly RequestInterface $request
    ) {
    }

    /**
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function beforeRenderResult(Page $subject, ResponseInterface $response): void
    {
        if (!$this->localeDirection->isRtl()
            || strtolower((string)$this->request->getFullActionName()) === self::CONTENT_RENDERER
        ) {
            return;
        }

        $this->pageConfig->setElementAttribute(Config::ELEMENT_TYPE_HTML, 'dir', 'rtl');
        $this->pageConfig->addPageAsset('SR_AdminRtl::css/rtl.css');
    }
}
