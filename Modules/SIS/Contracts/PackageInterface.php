<?php

namespace Modules\SIS\Contracts;

use Modules\SISPRO\Models\Paquete;

interface PackageInterface
{
    public function create(object $data) : Paquete;

    public function destroy(int $id);

    public function compress();
}
