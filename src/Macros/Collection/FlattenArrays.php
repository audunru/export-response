<?php

namespace audunru\ExportResponse\Macros\Collection;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Arr;
use Illuminate\Support\Enumerable;

class FlattenArrays
{
    public function __invoke()
    {
        return function (?array $columns = null): Enumerable {
            $replaceIfEmpty = function (mixed $value, mixed $replace = null) {
                return in_array($value, [null, '', [], false], true) ? $replace : $value;
            };

            $items = $this->map(function (mixed $item) use ($replaceIfEmpty) {
                if ($item instanceof Arrayable) {
                    $item = $item->toArray();
                }
                if (is_array($item)) {
                    return array_map($replaceIfEmpty, Arr::dot($item));
                }

                return $item;
            });

            if (! is_null($columns)) {
                $keys = array_fill_keys($columns, null);

                return $items->map(function (array $item) use ($keys) {
                    return array_replace($keys, array_intersect_key($item, $keys));
                });
            }

            $keys = $items->reduce(function (array $carry, $item) {
                return array_replace($carry, array_fill_keys(array_keys($item), null));
            }, []);

            return $items->map(function (array $item) use ($keys) {
                return array_replace($keys, $item);
            });
        };
    }
}
