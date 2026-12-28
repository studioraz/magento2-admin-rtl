/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

// Shared by all locales. The layout mixins do nothing when the direction is LTR.
var config = {
    config: {
        mixins: {
            'Magento_Ui/js/grid/resize': {'SR_AdminRtl/js/mixin/grid-resize': true},
            'Magento_Ui/js/grid/toolbar': {'SR_AdminRtl/js/mixin/grid-toolbar': true},
            'Magento_Ui/js/modal/modal': {'SR_AdminRtl/js/mixin/modal': true},
            'Magento_Backend/js/dashboard/chart': {'SR_AdminRtl/js/mixin/dashboard-chart': true},
            'mage/calendar': {'SR_AdminRtl/js/mixin/calendar': true},
            'mage/adminhtml/wysiwyg/tiny_mce/tinymceAdapter': {'SR_AdminRtl/js/mixin/editor': true},
            'Magento_PageBuilder/js/page-builder': {'SR_AdminRtl/js/mixin/page-builder': true},
            'Magento_PageBuilder/js/content-type/preview': {'SR_AdminRtl/js/mixin/content-type-preview': true},
            'Magento_PageBuilder/js/content-type/column/resize': {'SR_AdminRtl/js/mixin/column-resize': true},
            'Magento_PageBuilder/js/content-type/column-line/preview': {'SR_AdminRtl/js/mixin/column-line-preview': true},
            'Magento_PageBuilder/js/content-type/column-line/drag-and-drop': {'SR_AdminRtl/js/mixin/column-line-drag-and-drop': true},
            'Magento_PageBuilder/js/content-type/slider/preview': {'SR_AdminRtl/js/mixin/slider-preview': true},
            'Magento_PageBuilder/js/content-type/products/preview': {'SR_AdminRtl/js/mixin/products-preview': true}
        }
    }
};
