/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

define(['tinymce'], function (tinyMCE) {
    'use strict';

    return function (target) {
        var getSettings = target.getSettings;

        if (document.documentElement.dir !== 'rtl') {
            return target;
        }

        // Inline language data: mirrors the interface and stops the editor requesting a langs/*.js file.
        tinyMCE.addI18n('rtl', {_dir: 'rtl'});

        target.getSettings = function () {
            var settings = getSettings.apply(this, arguments),
                element = document.getElementById(this.getId());

            settings.language = 'rtl';
            // The content follows the edited element, which may sit inside an LTR canvas.
            settings.directionality = element ? getComputedStyle(element).direction : 'rtl';

            return settings;
        };

        return target;
    };
});
