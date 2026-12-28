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

        return target.extend({
            // The end cap starts at the right edge, and pageXOffset is negative when scrolled.
            updateRightCap: function () {
                this.$rightCap.style.transform = 'translate(' + (-this._toolbarWidth - this._wScrollLeft) + 'px,0px)';

                return this;
            },

            // Core detects changed column widths by offsetLeft, which in RTL covers only the last column.
            checkTableWidth: function () {
                var col = this.$cols[this.$cols.length - 2],
                    startOffset = this.$table.offsetWidth - col.offsetLeft - col.offsetWidth;

                if (this._startOffset !== startOffset) {
                    this._startOffset = startOffset;
                    this._rightBorder = null;
                }

                return this._super();
            }
        });
    };
});
