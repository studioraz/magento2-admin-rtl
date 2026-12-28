/**
 * Copyright © 2026 Studio Raz. All rights reserved.
 * See LICENSE for license details.
 */

define(['jquery', 'knockout', 'Magento_PageBuilder/js/events'], function ($, ko, events) {
    'use strict';

    return function (PageBuilder) {
        var initListeners = PageBuilder.prototype.initListeners;

        if (document.documentElement.dir !== 'rtl') {
            return PageBuilder;
        }

        /** The canvas follows the content, not the admin. The switch lasts until the page is closed. */
        PageBuilder.prototype.initListeners = function () {
            /** Some previews (products, HTML code, blocks) are iframes, which do not inherit the direction. */
            var applyToFrame = function (frame) {
                    // Frames of other sites, such as videos, have no accessible document
                    if (frame.contentDocument) {
                        frame.contentDocument.documentElement.dir = this.contentDirection();
                    }
                }.bind(this),
                applyDirection = function () {
                    $('#' + this.id).attr('dir', this.contentDirection()).find('iframe').each(function () {
                        applyToFrame(this);
                    });
                }.bind(this);

            initListeners.call(this);
            this.contentDirection = ko.observable(this.config['content_direction'] || 'rtl');

            events.on('stage:' + this.id + ':renderAfter', function () {
                applyDirection();
                // Load events do not bubble, but they can be captured
                document.getElementById(this.id).addEventListener('load', function (event) {
                    if (event.target.tagName === 'IFRAME') {
                        applyToFrame(event.target);
                    }
                }, true);
            }.bind(this));

            this.contentDirection.subscribe(function (direction) {
                applyDirection();
                $('#' + this.id + ' .slick-initialized').each(function () {
                    $(this).slick('slickSetOption', 'rtl', direction === 'rtl', true);
                });
            }, this);
        };

        /** Switches the preview between RTL and LTR content. */
        PageBuilder.prototype.toggleContentDirection = function () {
            this.contentDirection(this.contentDirection() === 'rtl' ? 'ltr' : 'rtl');
        };

        Object.defineProperty(PageBuilder.prototype, 'viewportTemplate', {
            /** Page Builder's own switcher, followed by the direction switch. */
            get: function () {
                return 'SR_AdminRtl/page-builder/viewport-switcher';
            }
        });

        return PageBuilder;
    };
});
