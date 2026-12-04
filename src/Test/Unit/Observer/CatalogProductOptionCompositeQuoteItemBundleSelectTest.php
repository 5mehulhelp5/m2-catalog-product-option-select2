<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionSelect2\Test\Unit\Observer;

use Infrangible\CatalogProductOptionSelect2\Model\OptionType;
use Infrangible\CatalogProductOptionSelect2\Observer\CatalogProductOptionCompositeQuoteItemBundleSelect;
use Magento\Catalog\Model\Product\Option;
use Magento\Framework\DataObject;
use Magento\Framework\Event\Observer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests choosing the block of drop-downs for options of the type "select2" in bundle items.
 */
class CatalogProductOptionCompositeQuoteItemBundleSelectTest extends TestCase
{
    /**
     * Returns option types and whether the block of drop-downs is chosen for them.
     *
     * @return array<string, array{string, bool}>
     */
    public static function provideTypes(): array
    {
        return [
            'select2'  => [OptionType::SELECT2, true],
            'checkbox' => ['checkbox', false]
        ];
    }

    /**
     * @dataProvider provideTypes
     */
    #[DataProvider('provideTypes')]
    public function testChoosesTheBlockOfDropDowns(string $type, bool $useMultipleBlock): void
    {
        $option = $this->createStub(Option::class);
        $option->method('getType')->willReturn($type);

        $result = new DataObject(['use_multiple_block' => false]);

        (new CatalogProductOptionCompositeQuoteItemBundleSelect())->execute(
            new Observer(['option' => $option, 'result' => $result])
        );

        $this->assertSame($useMultipleBlock, $result->getData('use_multiple_block'));
    }
}
