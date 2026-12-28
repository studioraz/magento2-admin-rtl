/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

define(['SR_AdminRtl/js/page-builder/mirror'], function (mirror) {
    'use strict';

    return function (dragAndDrop) {
        var calculateDropPositions = dragAndDrop.calculateDropPositions;

        if (document.documentElement.dir === 'rtl') {
            /** @inheritdoc */
            dragAndDrop.calculateDropPositions = function (line) {
                return mirror.run(line, function () {
                    return calculateDropPositions(line);
                });
            };
        }

        return dragAndDrop;
    };
});
