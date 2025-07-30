<?php

namespace Modules\SIS\Contracts;

use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Response;
use Modules\SISPRO\Models\Paquete;

interface PackageInterface
{
    public function create(object $data) : Paquete;

    public function update(object $data, int $idPackage) : Paquete;

    public function delete(int $idPackage): bool;


    /**
     * @param  int  $idPackage
     * @return \Illuminate\Http\Response|\Illuminate\Contracts\Routing\ResponseFactory
     */
    public function download(int $idPackage);

}
