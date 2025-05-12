<?php

namespace Modules\SIS\Contracts;

use Modules\SIS\Models\PackageProcess;

interface PackageProcessInterface
{
    public function sendPackage(int $idPackage) : PackageProcess;

    public function checkPackage(int $idPackage) : PackageProcess;
}
