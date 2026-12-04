<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionSelect2\Plugin\Catalog\Block\Product\View\Options\Type;

use Infrangible\CatalogProductOptionSelect2\Model\OptionType;
use Infrangible\Core\Helper\Registry;
use Magento\Catalog\Block\Product\View\Options\Type\Select\MultipleFactory;

/**
 * Renders options of the type "select2" with the block Select\Multiple, which Magento only uses for drop-downs and
 * multiple selects. The option is registered meanwhile, so that the plugin of the select block turns the list into a
 * drop-down.
 */
class Select
{
    /**
     * @param MultipleFactory $multipleFactory
     * @param Registry $registryHelper
     */
    public function __construct(
        protected MultipleFactory $multipleFactory,
        protected Registry $registryHelper
    ) {
    }

    /**
     * Renders the values of an option of the type "select2" as drop-down; other types are left to Magento.
     *
     * @param \Magento\Catalog\Block\Product\View\Options\Type\Select $subject
     * @param callable $proceed
     *
     * @phpstan-param callable(): string $proceed
     *
     * @return string
     */
    public function aroundGetValuesHtml(
        \Magento\Catalog\Block\Product\View\Options\Type\Select $subject,
        callable $proceed
    ): string {
        $option = $subject->getOption();

        if ($option->getType() !== OptionType::SELECT2) {
            return $proceed();
        }

        $this->registryHelper->register(OptionType::REGISTRY_KEY, $option, false, true);

        try {
            $optionBlock = $this->multipleFactory->create();

            $optionBlock->setOption($option);
            $optionBlock->setProduct($subject->getProduct());
            $optionBlock->setData('skip_js_reload_price', 1);

            return $optionBlock->toHtml();
        } finally {
            $this->registryHelper->unregister(OptionType::REGISTRY_KEY);
        }
    }
}
