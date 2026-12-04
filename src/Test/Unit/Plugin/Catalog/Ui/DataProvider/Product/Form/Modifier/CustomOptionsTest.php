<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionSelect2\Test\Unit\Plugin\Catalog\Ui\DataProvider\Product\Form\Modifier;

use FeWeDev\Base\Arrays;
use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionSelect2\Plugin\Catalog\Ui\DataProvider\Product\Form\Modifier\CustomOptions;
use PHPUnit\Framework\TestCase;

/**
 * Tests showing the grid of values in the product form for options of the type "select2".
 */
class CustomOptionsTest extends TestCase
{
    /**
     * Returns the meta data of the custom options with the given types that show the grid of values.
     *
     * @param string[] $types
     *
     * @return array<string, mixed>
     */
    private function createMeta(array $types): array
    {
        $config = ['groupsConfig' => ['select' => ['values' => $types, 'indexes' => ['values']]]];
        $type = ['type' => ['arguments' => ['data' => ['config' => $config]]]];
        $option = ['container_option' => ['children' => ['container_common' => ['children' => $type]]]];
        $grid = ['options' => ['children' => ['record' => ['children' => $option]]]];

        return ['custom_options' => ['children' => $grid]];
    }

    public function testAddsSelect2ToTheTypesWithValues(): void
    {
        $types = ['drop_down', 'radio', 'checkbox', 'multiple'];

        $result = (new CustomOptions(new Arrays(new Variables())))->afterModifyMeta(
            $this->createStub(\Magento\Catalog\Ui\DataProvider\Product\Form\Modifier\CustomOptions::class),
            $this->createMeta($types)
        );

        $this->assertSame($this->createMeta(array_merge($types, ['select2'])), $result);
    }
}
