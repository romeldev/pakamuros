<?php

namespace Modules\SIS\Http\Controllers;

use App\SIGH\Models\Common\Auditoria;
use Carbon\Carbon;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\SIS\Http\Resources\PackageResource;
use Modules\SIS\Services\PackageProcessService;
use Modules\SIS\Services\PackageService;
use Modules\SISPRO\Http\Requests\PaqueteRequest;
use Modules\SISPRO\Http\Resources\PaqueteResource;
use Modules\SISPRO\Models\Paquete;
use Illuminate\Http\Request;
use Modules\SIS\Http\Requests\SearchFuaRequest;
use Modules\SIS\Http\Resources\PackageInfoResource;
use Modules\SIS\Http\Resources\PackageRecordResource;
use Modules\SIS\Http\Resources\PackageShowResource;
use Modules\SISPRO\Models\Fua;
use Modules\SISPRO\Models\Maestra\EstadoFua;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $data = Paquete::where('Provider', 'SETISIS')
            ->with([
                'Resumen',
                'PackageProcess',
                'Digitador',
            ])
            ->when($request->FechaRegistro, function($query, $value) {
                $query->whereDate('FechaRegistro', $value);
            })
            ->when($request->NombrePaquete, function($query, $value) {
                $query->where('Nombre', 'like', "%$value%");
            })

            ->orderBy('Nombre', 'desc')
            ->paginate($request->itemsPerPage?? 10)
            ;

        return PackageResource::collection($data);
    }

    public function store(PaqueteRequest $request, PackageService $packageService)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $paquete = $packageService->create($request);
            Auditoria::Agregar( auth()->id(), Auditoria::AGREGAR, $paquete->IdPaquete, $paquete->getTable(), deviceName(), '' );
            // return new PaqueteResource($paquete);
            DB::connection('sispro')->commit();
            return new PackageResource($paquete);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(PaqueteRequest $request, PackageService $packageService, int $id)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $paquete = $packageService->update($request, $id);
            Auditoria::Agregar( auth()->id(), Auditoria::MODIFICAR, $paquete->IdPaquete, $paquete->getTable(), deviceName(), '' );
            // return new PaqueteResource($paquete);
            DB::connection('sispro')->commit();
            return new PackageResource($paquete);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function download(PackageService $packageService, $id)
    {
        $response = $packageService->download($id);
        return $response;
    }

    public function show(int $id)
    {
        $package = Paquete::findOrFail($id);
        return new PackageShowResource($package);
    }

    public function destroy(int $id, PackageService $packageService)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $package = Paquete::findOrFail($id);
            $packageService->delete($id);
            Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $package->IdPaquete, $package->getTable(), deviceName(), '' );
            // return response()->json(['message' => 'Package deleted successfully'], 200);
            DB::connection('sispro')->commit();
            return response()->json(['message' => 'Package deleted successfully'], 200);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    // fuas pendientes de enviar
    public function searchFuas(Request $request)
    {
        $exceptionIds = $request->exceptions ?? [];

        $hasExceptions = count($exceptionIds) > 0;

        $data = Fua::query()
            ->whereDate("FechaAtencion", '>=', $request->FechaDesde)
            ->whereDate("FechaAtencion", '<=', $request->FechaHasta)
            ->when($request->Prestacion, function($query, $value) {
                $query->where('CodigoPrestacion', $value);
            })
            ->when($request->IdDigitador, function($query, $value) {
                $query->where('IdDigitador', $value);
            })
            ->when($request->Correlativo, function($query, $value) {
                $query->where('Correlativo', $value);
            })
            ->when($hasExceptions, function($query) use($exceptionIds) {
                $query->whereNotIn('IdFua', $exceptionIds);
            })
            ->when($request->SoloAuditor, function($query) {
                $query->where('IdAuditor', auth()->id());
            })
            ->where('IdEstado', EstadoFua::CERRADO)
            ->get()
            ;
        return PackageRecordResource::collection($data);
    }

    public function info($id)
    {
        $package = Paquete::findOrFail($id);
        $package->load([
            'Fuas.Atencion',
        ]);
        return new PackageInfoResource($package);
    }

    public function send($id, PackageProcessService $service)
    {
        $packageProcess = $service->sendPackage($id);
        return $packageProcess;
    }

    public function check($id, PackageProcessService $service)
    {
        $packageProcess = $service->checkPackage($id);
        return $packageProcess;
    }
}
