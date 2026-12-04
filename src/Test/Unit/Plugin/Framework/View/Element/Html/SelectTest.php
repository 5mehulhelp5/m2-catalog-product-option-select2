<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionSelect2\Test\Unit\Plugin\Framework\View\Element\Html;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionSelect2\Model\OptionType;
use Infrangible\CatalogProductOptionSelect2\Plugin\Framework\View\Element\Html\Select;
use Infrangible\Core\Helper\Registry;
use Magento\Catalog\Model\Product\Option;
use Magento\Catalog\Model\Product\Option\Value;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionException;

/**
 * Tests turning the list of an option of the type "select2" into a drop-down.
 */
class SelectTest extends TestCase
{
    /** @var Registry */
    private Registry $registry;

    /**
     * Creates the registry.
     *
     * @return void
     */
    protected function setUp(): void
    {
        /** @noinspection PhpDeprecationInspection the registry helper of m2-core works with Magento's registry */
        $this->registry = new Registry(new \Magento\Framework\Registry());
    }

    /**
     * Returns the select that the block Select\Multiple of Magento prepares for option 12.
     *
     * @return \Magento\Framework\View\Element\Html\Select
     * @throws ReflectionException
     */
    private function createList(): object
    {
        $select = (new ReflectionClass(\Magento\Framework\View\Element\Html\Select::class))
            ->newInstanceWithoutConstructor();

        $select->setData(
            [
                'id'           => 'select_12',
                'name'         => 'options[12][]',
                'class'        => 'multiselect admin__control-multiselect required product-custom-option',
                'extra_params' => ' data-selector="options[12][]"'
            ]
        );
        $select->setOptions([['value' => '34', 'label' => 'Red', 'params' => []]]);

        return $select;
    }

    /**
     * Registers option 12 with the given requirement and preselected value.
     *
     * @param bool $isRequire
     * @param bool $hasPreselect
     *
     * @return void
     */
    private function registerOption(bool $isRequire, bool $hasPreselect = false): void
    {
        $value = $this->createStub(Value::class);
        $value->method('getData')->willReturnCallback(
            fn(string $key = ''): ?string => $key === 'preselect' && $hasPreselect ? '1' : null
        );

        $option = $this->createStub(Option::class);
        $option->method('getId')->willReturn('12');
        $option->method('getIsRequire')->willReturn($isRequire);
        $option->method('getValues')->willReturn([$value]);

        $this->registry->register(OptionType::REGISTRY_KEY, $option);
    }

    /**
     * Returns the labels of the entries of the select.
     *
     * @param \Magento\Framework\View\Element\Html\Select $select
     *
     * @return string[]
     */
    private function getLabels(\Magento\Framework\View\Element\Html\Select $select): array
    {
        return array_map(
            fn(array $entry): string => (string)$entry['label'],
            $select->getOptions()
        );
    }

    /**
     * @throws ReflectionException
     */
    public function testLeavesSelectsOfOtherOptionsUnchanged(): void
    {
        $select = $this->createList();
        $data = $select->getData();

        (new Select($this->registry, new Variables(), true))->beforeGetHtml($select);

        $this->assertSame($data, $select->getData());
        $this->assertSame(['Red'], $this->getLabels($select));
    }

    /**
     * @throws ReflectionException
     */
    public function testTurnsTheListIntoADropDown(): void
    {
        $this->registerOption(true);
        $select = $this->createList();

        (new Select($this->registry, new Variables()))->beforeGetHtml($select);

        $this->assertSame('options[12]', $select->getData('name'));
        $this->assertSame('required product-custom-option admin__control-select', $select->getClass());
        $this->assertSame(' data-selector="options[12]"', $select->getData('extra_params'));
        $this->assertSame(['-- Please Select --', 'Red'], $this->getLabels($select));
    }

    /**
     * @throws ReflectionException
     */
    public function testAddsTheWidgetInTheStorefront(): void
    {
        $this->registerOption(false);
        $select = $this->createList();

        (new Select($this->registry, new Variables(), true))->beforeGetHtml($select);

        $this->assertSame('product-custom-option admin__control-select', $select->getClass());
        $this->assertSame(
            ' data-selector="options[12]" data-mage-init=\'{"catalogProductOptionSelect2": {}}\'',
            $select->getData('extra_params')
        );
    }

    /**
     * @throws ReflectionException
     */
    public function testOmitsPleaseSelectForARequiredOptionWithPreselectedValue(): void
    {
        $this->registerOption(true, true);
        $select = $this->createList();

        (new Select($this->registry, new Variables()))->beforeGetHtml($select);

        $this->assertSame(['Red'], $this->getLabels($select));
    }

    /**
     * @throws ReflectionException
     */
    public function testKeepsPleaseSelectForAnOptionalOptionWithPreselectedValue(): void
    {
        $this->registerOption(false, true);
        $select = $this->createList();

        (new Select($this->registry, new Variables()))->beforeGetHtml($select);

        $this->assertSame(['-- Please Select --', 'Red'], $this->getLabels($select));
    }
}
