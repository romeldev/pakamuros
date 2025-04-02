<?php

namespace Modules\SIS\Contracts;

use Modules\SISPRO\Models\Fua;

interface TramaBuilderInterface
{
    public function build(Fua $fua): array;
}
