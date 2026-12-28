/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

define(['jquery'], function ($) {
    'use strict';

    return function (Preview) {
        var buildSlickConfig = Preview.prototype.buildSlickConfig;

        if (document.documentElement.dir === 'rtl') {
            /** @inheritdoc */
            Preview.prototype.buildSlickConfig = function () {
                return $.extend(buildSlickConfig.apply(this, arguments), {
                    rtl: $(this.element).closest('.pagebuilder-stage').attr('dir') === 'rtl'
                });
            };
        }

        return Preview;
    };
});
