<?php

namespace Modules\SIS\Contracts;

interface PackageBuilder
{
    public function build(object $detail, bool $toString);
}
