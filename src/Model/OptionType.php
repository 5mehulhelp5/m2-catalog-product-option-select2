<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionSelect2\Model;

/**
 * The custom option type of the module, in the group "select" of Magento, and the registry key of the option whose
 * values are rendered.
 */
class OptionType
{
    public const SELECT2 = 'select2';

    public const REGISTRY_KEY = 'infrangible_catalog_product_option_select2';
}
