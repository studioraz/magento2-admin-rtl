/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

define(['jquery'], function ($) {
    'use strict';

    return function (target) {
        var attach = $.datepicker._attachments;

        if (document.documentElement.dir === 'rtl') {
            // Library defaults, so pickers opened without the mage/calendar widget are covered too.
            $.datepicker.setDefaults({isRTL: true});
            $.timepicker.setDefaults({isRTL: true});

            // For RTL the library puts the button before the input, but the admin CSS styles "input + button".
            $.datepicker._attachments = function (input, inst) {
                attach.call(this, input, inst);

                if (inst.trigger) {
                    input.after(inst.trigger);
                }
            };
        }

        return target;
    };
});
