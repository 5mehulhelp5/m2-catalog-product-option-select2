<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionSelect2\Plugin\Catalog\Ui\DataProvider\Product\Form\Modifier;

use FeWeDev\Base\Arrays;
use Infrangible\CatalogProductOptionSelect2\Model\OptionType;

/**
 * Shows the grid of values in the product form of the admin for options of the type "select2", like for the other
 * types of the group "select".
 */
class CustomOptions
{
    /**
     * @param Arrays $arrays
     */
    public function __construct(protected Arrays $arrays)
    {
    }

    /**
     * Adds the type "select2" to the types that show the grid of values.
     *
     * @param \Magento\Catalog\Ui\DataProvider\Product\Form\Modifier\CustomOptions $subject
     * @param array $meta
     *
     * @phpstan-param array<int|string, mixed> $meta
     *
     * @return array
     * @phpstan-return array<int|string, mixed>
     *
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterModifyMeta(
        \Magento\Catalog\Ui\DataProvider\Product\Form\Modifier\CustomOptions $subject,
        array $meta
    ): array {
        return $this->arrays->addDeepValue(
            $meta,
            [
                \Magento\Catalog\Ui\DataProvider\Product\Form\Modifier\CustomOptions::GROUP_CUSTOM_OPTIONS_NAME,
                'children',
                \Magento\Catalog\Ui\DataProvider\Product\Form\Modifier\CustomOptions::GRID_OPTIONS_NAME,
                'children',
                'record',
                'children',
                \Magento\Catalog\Ui\DataProvider\Product\Form\Modifier\CustomOptions::CONTAINER_OPTION,
                'children',
                \Magento\Catalog\Ui\DataProvider\Product\Form\Modifier\CustomOptions::CONTAINER_COMMON_NAME,
                'children',
                \Magento\Catalog\Ui\DataProvider\Product\Form\Modifier\CustomOptions::FIELD_TYPE_NAME,
                'arguments',
                'data',
                'config',
                'groupsConfig',
                'select',
                'values'
            ],
            OptionType::SELECT2,
            false,
            true
        );
    }
}
