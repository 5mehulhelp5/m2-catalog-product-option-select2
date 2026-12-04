/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

define([
    'jquery',
    'Infrangible_Select2/js/select2'
], function ($) {
    'use strict';

    /**
     * Renders an entry of the opened list with the classes of its value, so that other modules can mark entries.
     *
     * @param {Object} data the entry
     * @param {HTMLElement} container the element of the entry in the list
     * @returns {String}
     */
    function renderResult(data, container) {
        if (data.element) {
            $(container).addClass($(data.element).attr('class'));
        }

        return data.text;
    }

    // $.widget() returns the constructor, which is $.infrangible.catalogProductOptionSelect2
    return $.widget('infrangible.catalogProductOptionSelect2', {
        options: {
            dropdownCssClass: 'product-custom-option-select2'
        },

        /**
         * Shows the drop-down of a custom option with Select2.
         */
        _create: function () {
            const select = this.element;

            select.select2({
                dropdownParent: select.parent(),
                dropdownCssClass: this.options.dropdownCssClass,
                minimumResultsForSearch: Infinity,
                templateResult: renderResult
            });

            // the validation message of the option follows the drop-down, so it is placed below the Select2 box
            select.insertAfter(select.next());
        }
    });
});
