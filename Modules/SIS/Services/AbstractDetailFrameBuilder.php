<?php

namespace Modules\SIS\Services;

use Modules\SIS\Contracts\FrameDetailBuilder;

abstract class AbstractDetailFrameBuilder implements FrameDetailBuilder
{
    public static function collection(iterable $data, bool $toString = true): array
    {
        if (!is_iterable($data)) {
            throw new \InvalidArgumentException("Expected iterable data");
        }

        $collection = [];
        foreach ($data as $item) {
            $collection[] = (new static())->build($item, $toString);
        }
        return $collection;
    }
}
