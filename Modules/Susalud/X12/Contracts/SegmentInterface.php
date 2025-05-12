<?php

namespace Modules\Susalud\X12\Contracts;

interface SegmentInterface
{
    public function fromEdiStr(String $ediLine) :array;

    public function toEdiStr(): string;

}
