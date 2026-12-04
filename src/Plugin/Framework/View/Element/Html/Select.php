<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionSelect2\Plugin\Framework\View\Element\Html;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionSelect2\Model\OptionType;
use Infrangible\Core\Helper\Registry;
use Magento\Catalog\Model\Product\Option;
use Magento\Framework\DataObject;

/**
 * Turns the list that the block Select\Multiple renders for an option of the type "select2" into a drop-down: a single
 * value, the classes of a drop-down and the entry "-- Please Select --". In the storefront, the drop-down also gets the
 * Select2 widget.
 */
class Select
{
    /**
     * @param Registry $registryHelper
     * @param Variables $variables
     * @param bool $initWidget
     */
    public function __construct(
        protected Registry $registryHelper,
        protected Variables $variables,
        protected bool $initWidget = false
    ) {
    }

    /**
     * Changes the select of an option of the type "select2" before it is rendered.
     *
     * @param \Magento\Framework\View\Element\Html\Select $subject
     *
     * @return void
     */
    public function beforeGetHtml(\Magento\Framework\View\Element\Html\Select $subject): void
    {
        $option = $this->registryHelper->registry(OptionType::REGISTRY_KEY);

        if (! $option instanceof Option) {
            return;
        }

        $name = sprintf('options[%d]', $this->variables->intValue($option->getId()));
        $listName = $this->variables->stringValueOrDefault($subject->getData('name'));

        $subject->setData('name', $name);
        $subject->setClass(
            ($option->getIsRequire() ? 'required ' : '') . 'product-custom-option admin__control-select'
        );

        $extraParams = $this->variables->stringValueOrDefault($subject->getData('extra_params'));

        if ($listName !== '') {
            $extraParams = str_replace(
                sprintf('data-selector="%s"', $listName),
                sprintf('data-selector="%s"', $name),
                $extraParams
            );
        }

        if ($this->initWidget) {
            $extraParams .= ' data-mage-init=\'{"catalogProductOptionSelect2": {}}\'';
        }

        $subject->setData('extra_params', $extraParams);

        if ($this->addPleaseSelect($option)) {
            $subject->setOptions(
                array_merge(
                    [['value' => '', 'label' => __('-- Please Select --'), 'params' => []]],
                    $subject->getOptions()
                )
            );
        }
    }

    /**
     * Checks if the drop-down needs the entry "-- Please Select --", which a required option with a preselected value
     * (module Catalog Product Option Preselect) does not.
     *
     * @param Option $option
     *
     * @return bool
     */
    private function addPleaseSelect(Option $option): bool
    {
        if (! $option->getIsRequire()) {
            return true;
        }

        foreach ($option->getValues() ?? [] as $value) {
            if ($value instanceof DataObject && $value->getData('preselect')) {
                return false;
            }
        }

        return true;
    }
}
