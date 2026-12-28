/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

define(['mage/translate'], function ($t) {
    'use strict';

    return function (Preview) {
        var bindEvents = Preview.prototype.bindEvents;

        /**
         * Slides are named "Slide 1", "Slide 2" and so on. Page Builder looks up the whole name, number included, so
         * no translation can match it.
         *
         * @inheritdoc
         */
        Preview.prototype.bindEvents = function () {
            var displayLabel = this.displayLabel;

            displayLabel.subscribe(function (label) {
                var slide = /^Slide (\d+)$/.exec(label);

                if (slide) {
                    displayLabel($t('Slide') + ' ' + slide[1]);
                }
            });

            return bindEvents.apply(this, arguments);
        };

        return Preview;
    };
});
