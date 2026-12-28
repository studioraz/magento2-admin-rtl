/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

define(['jquery'], function ($) {
    'use strict';

    return function (target) {
        if (document.documentElement.dir !== 'rtl') {
            return target;
        }

        $.widget('mage.modal', target, {
            /** Stacked slide-outs step from the right edge. */
            _setActive: function () {
                var style;

                this._super();
                style = this.modal[0].style;

                if (style.marginLeft) {
                    style.marginRight = style.marginLeft;
                    style.marginLeft = '';
                }
            }
        });

        return $.mage.modal;
    };
});
