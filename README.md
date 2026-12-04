# Infrangible Catalog Product Option Select2

Adds the custom option type "Select2": a drop-down for product options that is rendered as a styled selection box
instead of the plain browser list.

## Behavior

Plain browser drop-downs look different in every browser and can hardly be styled. The module adds the input type
"Select2" to the group "Select" of the custom options, next to Drop-down, Radio Buttons, Checkbox and Multiple Select.

- An option of the type works like a drop-down: one value can be chosen, and prices, cart, orders and their
  validation work as for a drop-down.
- On the product page, the drop-down is shown with the [Select2](https://select2.org/) library. The list has no search
  field. Its entries keep the classes of their values, so that themes and other modules can mark single entries.
- The drop-down starts with the entry "-- Please Select --", unless the option is required and one of its values is
  preselected (module [Catalog Product Option Preselect](https://www.infrangible.dev/modules/catalog-product-option-preselect)).
- Where products are configured in the admin, for example when creating an order, the option is a plain drop-down.
- In GraphQL, the option is a `CustomizableDropDownOption`, and cart and wishlist items show its chosen value like
  that of a drop-down.
- In bundle items of the module
  [Catalog Product Option Composite](https://www.infrangible.dev/modules/catalog-product-option-composite), the option
  is shown as a drop-down as well.

The opened list has the CSS class `product-custom-option-select2`; the Select2 library and its styles come with the
module [Select2](https://www.infrangible.dev/modules/select2).

## Configuration

Open a product in the admin, add an option under Customizable Options and choose "Select2" as option type. The values
are entered like those of a drop-down. There are no settings.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-catalog-product-option-select2
bin/magento module:enable Infrangible_CatalogProductOptionSelect2
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Catalog Product Option Select2 is licensed under the MIT License - see the LICENSE file for details.
