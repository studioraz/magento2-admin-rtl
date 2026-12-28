/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

define([], function () {
    'use strict';

    return function (target) {
        if (document.documentElement.dir !== 'rtl') {
            return target;
        }

        // Core widens a column when pageX grows; negating both ends of the drag mirrors that.
        return target.extend({
            mousedownHandler: function (event) {
                var result = this._super(event);

                this.resizeConfig.curResizeElem.position = -event.pageX;

                return result;
            },

            mousemoveHandler: function (event) {
                var pageX = event.pageX;

                event.pageX = -pageX;
                this._super(event);
                event.pageX = pageX;
            }
        });
    };
});
