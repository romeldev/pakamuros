<?php

namespace Modules\SIS\Contracts;

interface FrameDetailBuilder
{
    /**
     * @param object $detail An entity like FuaMedicamento, FuaInsumo, etc.
     * @param bool $toString Whether to return as string (default: true)
     * @return array|string
     */
    public function build(object $detail, bool $toString);

    /**
     * @param iterable $items
     * @param bool $toString Whether to return as string (default: true)
     * @return array|string
     */
    public static function collection(iterable $items, bool $toString);
}
