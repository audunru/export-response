<?php

namespace audunru\ExportResponse\Tests\Unit;

use audunru\ExportResponse\Macros\Collection\FlattenArrays;
use audunru\ExportResponse\Tests\Models\Product;
use audunru\ExportResponse\Tests\TestCase;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;

class FlattenArraysTest extends TestCase
{
    public function test_it_flattens_arrays()
    {
        Collection::macro('flattenArrays', app(FlattenArrays::class)());

        $result = collect([
            ['id' => 1, 'name' => 'Navn', 'data' => ['foo' => 'bar'], 'meta' => []],
            ['id' => 2, 'name' => 'Noe annet', 'data' => ['foo' => 'bar', 'bar' => 'foo']],
        ])->flattenArrays();

        $this->assertEquals(2, $result->count());
        $this->assertEquals(['id' => 1, 'name' => 'Navn', 'data.foo' => 'bar', 'data.bar' => null, 'meta' => null], $result->first());
        $this->assertEquals(['id' => 2, 'name' => 'Noe annet', 'data.foo' => 'bar', 'data.bar' => 'foo', 'meta' => null], $result->last());
    }

    public function test_it_flattens_arrays_in_lazy_collection()
    {
        LazyCollection::macro('flattenArrays', app(FlattenArrays::class)());

        $result = LazyCollection::make(function () {
            yield ['id' => 1, 'name' => 'Navn', 'data' => ['foo' => 'bar'], 'meta' => []];
            yield ['id' => 2, 'name' => 'Noe annet', 'data' => ['foo' => 'bar', 'bar' => 'foo']];
        })->flattenArrays();

        $this->assertEquals(2, $result->count());
        $this->assertEquals(['id' => 1, 'name' => 'Navn', 'data.foo' => 'bar', 'data.bar' => null, 'meta' => null], $result->first());
        $this->assertEquals(['id' => 2, 'name' => 'Noe annet', 'data.foo' => 'bar', 'data.bar' => 'foo', 'meta' => null], $result->last());
    }

    public function test_it_flattens_collection_of_models()
    {
        LazyCollection::macro('flattenArrays', app(FlattenArrays::class)());

        $result = collect([
            new Product(['description' => 'Name', 'gross_cost' => 100]),
            new Product(['description' => 'Other name', 'gross_cost' => 200]),
        ])->flattenArrays();

        $this->assertEquals(2, $result->count());
        $this->assertEquals(['description' => 'Name', 'gross_cost' => 100], $result->first());
        $this->assertEquals(['description' => 'Other name', 'gross_cost' => 200], $result->last());
    }

    public function test_it_keeps_zero_values()
    {
        $result = collect([
            ['int' => 0, 'float' => 0.0, 'string' => '0', 'null' => null, 'empty' => '', 'array' => [], 'false' => false],
        ])->flattenArrays();

        $this->assertSame(
            ['int' => 0, 'float' => 0.0, 'string' => '0', 'null' => null, 'empty' => null, 'array' => null, 'false' => null],
            $result->first()
        );
    }

    public function test_it_keeps_numeric_column_names()
    {
        $result = collect([
            ['name' => 'Navn', '2025' => 1],
            ['name' => 'Noe annet', '2026' => 2],
        ])->flattenArrays();

        $this->assertSame(['name' => 'Navn', '2025' => 1, '2026' => null], $result->first());
        $this->assertSame(['name' => 'Noe annet', '2025' => null, '2026' => 2], $result->last());
    }

    public function test_it_uses_given_columns()
    {
        $result = collect([
            ['id' => 1, 'data' => ['foo' => 'bar'], 'Price inc. VAT' => 125, '2025' => 5],
        ])->flattenArrays(['2025', 'Price inc. VAT', 'missing', 'data.foo']);

        $this->assertSame(['2025' => 5, 'Price inc. VAT' => 125, 'missing' => null, 'data.foo' => 'bar'], $result->first());
    }
}
