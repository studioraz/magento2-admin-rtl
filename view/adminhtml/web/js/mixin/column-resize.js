/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

define(['SR_AdminRtl/js/page-builder/mirror'], function (mirror) {
    'use strict';

    return function (Resize) {
        var determineColumnWidths = Resize.prototype.determineColumnWidths;

        if (document.documentElement.dir !== 'rtl') {
            return Resize;
        }

        /** The other geometry methods are only called from the column line's mouse handlers, already mirrored there. */
        Resize.prototype.determineColumnWidths = function (column) {
            var args = arguments;

            return mirror.run(column.parentContentType, function () {
                return determineColumnWidths.apply(this, args);
            }.bind(this));
        };

        return Resize;
    };
});
