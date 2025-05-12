<?php

namespace Modules\SIS\Contracts;

interface FrameBuilder
{
    /**
     * @param object $fua
     * @param bool $toString Whether to return as string (default: true)
     * @param object $digitador
     * @return array|string
     */
    public function build(object $fua, bool $toString = true, object $digitador);

    /**
     * @param iterable $items
     * @param object $digitador
     * @param bool $toString Whether to return as string (default: true)
     * @return array|string
     */
    public static function collection(iterable $items, object $digitador, bool $toString);
}
