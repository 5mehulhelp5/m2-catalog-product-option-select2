<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionSelect2\Test\Unit\Plugin\Catalog\Block\Product\View\Options\Type;

use Infrangible\CatalogProductOptionSelect2\Model\OptionType;
use Infrangible\CatalogProductOptionSelect2\Plugin\Catalog\Block\Product\View\Options\Type\Select;
use Infrangible\Core\Helper\Registry;
use Magento\Catalog\Block\Product\View\Options\Type\Select\Multiple;
use Magento\Catalog\Block\Product\View\Options\Type\Select\MultipleFactory;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Option;
use PHPUnit\Framework\TestCase;
use RuntimeException;

/**
 * Tests rendering options of the type "select2" with the block of drop-downs.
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
     * Returns the block of the select option types with an option of the given type.
     *
     * @param string $type
     * @param Product $product
     *
     * @return \Magento\Catalog\Block\Product\View\Options\Type\Select
     */
    private function createSubject(
        string $type,
        Product $product
    ): \Magento\Catalog\Block\Product\View\Options\Type\Select {
        $option = $this->createStub(Option::class);
        $option->method('getType')->willReturn($type);

        $subject = $this->createStub(\Magento\Catalog\Block\Product\View\Options\Type\Select::class);
        $subject->method('getOption')->willReturn($option);
        $subject->method('getProduct')->willReturn($product);

        return $subject;
    }

    /**
     * Returns the plugin with a factory that creates the given block.
     *
     * @param Multiple $multiple
     *
     * @return Select
     */
    private function createPlugin(Multiple $multiple): Select
    {
        $multipleFactory = $this->createStub(MultipleFactory::class);
        $multipleFactory->method('create')->willReturn($multiple);

        return new Select($multipleFactory, $this->registry);
    }

    public function testLeavesOtherTypesToMagento(): void
    {
        $multipleFactory = $this->createMock(MultipleFactory::class);
        $multipleFactory->expects($this->never())->method('create');

        $plugin = new Select($multipleFactory, $this->registry);

        $result = $plugin->aroundGetValuesHtml(
            $this->createSubject('drop_down', $this->createStub(Product::class)),
            fn(): string => '<magento/>'
        );

        $this->assertSame('<magento/>', $result);
    }

    public function testRendersSelect2WithTheBlockOfDropDowns(): void
    {
        $product = $this->createStub(Product::class);
        $subject = $this->createSubject(OptionType::SELECT2, $product);
        $registeredOption = null;

        $multiple = $this->createMock(Multiple::class);
        $multiple->expects($this->once())->method('setOption')->with($subject->getOption());
        $multiple->expects($this->once())->method('setProduct')->with($product);
        $multiple->expects($this->once())->method('setData')->with('skip_js_reload_price', 1);
        $multiple->expects($this->once())->method('toHtml')->willReturnCallback(
            function () use (&$registeredOption): string {
                $registeredOption = $this->registry->registry(OptionType::REGISTRY_KEY);

                return '<select/>';
            }
        );

        $result = $this->createPlugin($multiple)->aroundGetValuesHtml(
            $subject,
            fn(): string => '<magento/>'
        );

        $this->assertSame('<select/>', $result);
        $this->assertSame($subject->getOption(), $registeredOption);
        $this->assertNull($this->registry->registry(OptionType::REGISTRY_KEY));
    }

    public function testRemovesTheOptionFromTheRegistryAfterAFailure(): void
    {
        $multiple = $this->createStub(Multiple::class);
        $multiple->method('toHtml')->willThrowException(new RuntimeException('Rendering failed'));

        try {
            $this->createPlugin($multiple)->aroundGetValuesHtml(
                $this->createSubject(OptionType::SELECT2, $this->createStub(Product::class)),
                fn(): string => '<magento/>'
            );

            $this->fail('The failure of the block was expected');
        } catch (RuntimeException $exception) {
            $this->assertSame('Rendering failed', $exception->getMessage());
        }

        $this->assertNull($this->registry->registry(OptionType::REGISTRY_KEY));
    }
}
