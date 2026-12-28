/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

define(['jquery'], function ($) {
    'use strict';

    var active = false;

    /**
     * Reports an element's geometry on the mirrored axis, and swaps the sides of the positions written to it.
     *
     * @param {jQuery} element
     * @param {Number} axis - Sum of a point's position and its mirrored position
     * @returns {jQuery}
     */
    function mirrorElement(element, axis) {
        return $.extend(Object.create(element), {
            /** @inheritdoc */
            offset: function () {
                var offset = element.offset();

                return {top: offset.top, left: axis - offset.left - element.outerWidth()};
            },

            /** @inheritdoc */
            position: function () {
                var position = element.position();

                return {
                    top: position.top,
                    left: element.offsetParent().innerWidth() - position.left - element.outerWidth(true)
                };
            },

            /** @inheritdoc */
            css: function (name, value) {
                if (name === 'margin-left' && value === undefined) {
                    return element.css('margin-right');
                }
                if ($.isPlainObject(name) && 'left' in name && 'right' in name) {
                    name = $.extend({}, name, {left: name.right, right: name.left});
                }

                return element.css.apply(element, arguments.length > 1 ? [name, value] : [name]);
            }
        });
    }

    /**
     * @param {jQuery.Event} event
     * @param {Number} axis
     * @returns {jQuery.Event}
     */
    function mirrorEvent(event, axis) {
        return Object.create(event, {pageX: {value: axis - event.pageX}});
    }

    return {
        /**
         * Runs Page Builder's left-to-right column code on an RTL line as if the line were seen in a mirror.
         *
         * @param {Object} line - Column line content type
         * @param {Function} callback - Gets a function that mirrors an event
         * @param {Object} [placeholders] - Object whose dropPlaceholder and movePlaceholder are positioned
         * @returns {*}
         */
        run: function (line, callback, placeholders) {
            var element = line.preview.element,
                swapped = [],
                axis;

            /**
             * @param {Object} owner
             * @param {String} key
             */
            function swap(owner, key) {
                var original = owner[key],
                    mirrored = original && mirrorElement(original, axis);

                if (mirrored) {
                    owner[key] = mirrored;
                    swapped.push(function () {
                        // Rendering may have replaced the element meanwhile
                        if (owner[key] === mirrored) {
                            owner[key] = original;
                        }
                    });
                }
            }

            if (active || !element || element.closest('.pagebuilder-stage').attr('dir') !== 'rtl') {
                return callback(function (event) {
                    return event;
                });
            }

            axis = 2 * element.offset().left + element.outerWidth();
            active = true;

            try {
                line.children().forEach(function (column) {
                    swap(column.preview, 'element');
                });

                if (placeholders) {
                    swap(placeholders, 'dropPlaceholder');
                    swap(placeholders, 'movePlaceholder');
                }

                return callback(function (event) {
                    return mirrorEvent(event, axis);
                });
            } finally {
                swapped.forEach(function (restore) {
                    restore();
                });
                active = false;
            }
        }
    };
});
