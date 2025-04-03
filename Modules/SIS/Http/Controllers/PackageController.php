<?php

namespace Modules\SIS\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\SIS\Services\PackageService;
use Modules\SISPRO\Http\Requests\PaqueteRequest;
use Modules\SISPRO\Models\Paquete;

class PackageController extends Controller
{
    private PackageService $packageService;

    public function __construct(PackageService $packageService)
    {
        $this->packageService = $packageService;
    }

    public function store(PaqueteRequest $request)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $paquete = $this->packageService->create($request);
            dd('ok');
            $a = Auditoria::Agregar( auth()->id(), Auditoria::AGREGAR, $paquete->IdPaquete, $paquete->getTable(), deviceName(), '' );
            // return new PaqueteResource($paquete);
            DB::connection('sispro')->commit();
            return new PaqueteResource($paquete);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(Paquete $package)
    {

    }

    public function send(Paquete $package)
    {

    }

    public function check(Paquete $package)
    {

    }
}
