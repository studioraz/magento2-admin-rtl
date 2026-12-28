/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

define(['SR_AdminRtl/js/page-builder/mirror'], function (mirror) {
    'use strict';

    return function (Preview) {
        if (document.documentElement.dir !== 'rtl') {
            return Preview;
        }

        ['onResizingMouseMove', 'onDraggingMouseMove', 'onDroppingMouseMove'].forEach(function (method) {
            var original = Preview.prototype[method];

            /** @inheritdoc */
            Preview.prototype[method] = function (event, line, linePosition) {
                var self = this,
                    start = this.startDragEvent;

                return mirror.run(this.contentType, function (mirrored) {
                    self.startDragEvent = start && mirrored(start);

                    try {
                        return original.call(self, mirrored(event), line, linePosition);
                    } finally {
                        self.startDragEvent = start;
                    }
                }, this);
            };
        });

        return Preview;
    };
});
