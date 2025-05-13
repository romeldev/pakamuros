<?php

namespace Modules\SIS\Services;

use Modules\SIS\Contracts\FrameBuilder;

abstract class AbstractFrameBuilder implements FrameBuilder
{
    public static function collection(iterable $data, object $digitador, bool $toString = true): array
    {
        if (!is_iterable($data)) {
            throw new \InvalidArgumentException("Expected iterable data");
        }

        $collection = [];
        foreach ($data as $item) {
            $collection[] = (new static())->build($item, $toString, $digitador);
        }
        return $collection;
    }
}
