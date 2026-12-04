# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-foundation` 3.0 and `infrangible/m2-select2` 2.0.
- The template `product/view/options/type/select2.phtml` with an inline script is removed. The drop-down gets the
  Select2 widget through `data-mage-init` with the JavaScript component `catalogProductOptionSelect2`; themes that
  replaced the template style or configure the widget instead.
- The option whose values are rendered is registered as `infrangible_catalog_product_option_select2` instead of
  `current_option`.
- The properties of the plugins are typed.

### Fixed

- Options of the type could not be saved through the REST API or the option repository ("Invalid option value"),
  because Magento validated them like a text option instead of a drop-down.
- GraphQL queries of products with an option of the type failed ("Config element "" is not declared in GraphQL
  schema"). The option is now a `CustomizableDropDownOption`, and cart and wishlist items show its value.
- Configuring a product with an option of the type in the admin, for example when creating an order, failed, because
  Magento has no block for the type.
- The drop-down kept the attribute `data-selector` and the classes of a multiple select.
- In bundle items of `infrangible/m2-catalog-product-option-composite`, the drop-down had the entry
  "-- Please Select --" twice.
- The module used `infrangible/m2-core` and `fewedev/base` without requiring them.

### Changed

- The entry "-- Please Select --" is translated into 24 locales.
- The module is loaded after the modules it uses.
- Checks with PHPStan level 9, the Magento coding standard, ESLint and unit tests on every push.

### Added

- Unit tests.
- README with the behavior, the configuration, the requirements and the installation.
