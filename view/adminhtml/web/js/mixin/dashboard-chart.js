/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

define(['jquery', 'jquery-ui-modules/widget'], function ($) {
    'use strict';

    return function (target) {
        if (document.documentElement.dir !== 'rtl') {
            return target;
        }

        $.widget('mage.dashboardChart', target, {
            getChartSettings: function () {
                var settings = this._super(),
                    rtl = {rtl: true, textDirection: 'rtl'};

                settings.options.plugins = $.extend(true, {
                    legend: rtl,
                    tooltip: $.extend({titleAlign: 'right', bodyAlign: 'right'}, rtl)
                }, settings.options.plugins);

                return settings;
            }
        });

        return $.mage.dashboardChart;
    };
});
