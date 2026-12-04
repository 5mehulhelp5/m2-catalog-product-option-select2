<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionSelect2\Observer;

use Infrangible\CatalogProductOptionSelect2\Model\OptionType;
use Magento\Catalog\Model\Product\Option;
use Magento\Framework\DataObject;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * Lets the module Catalog Product Option Composite render options of the type "select2" in bundle items as drop-down.
 */
class CatalogProductOptionCompositeQuoteItemBundleSelect implements ObserverInterface
{
    /**
     * Chooses the block of drop-downs for options of the type "select2".
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $option = $observer->getData('option');
        $resultData = $observer->getData('result');

        if ($option instanceof Option && $option->getType() === OptionType::SELECT2 &&
            $resultData instanceof DataObject) {

            $resultData->setData('use_multiple_block', true);
        }
    }
}
