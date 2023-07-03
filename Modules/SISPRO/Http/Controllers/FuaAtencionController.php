<?php

namespace Modules\SISPRO\Http\Controllers;

use App\SIGH\Models\Common\AtencionTmp;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Modules\SISPRO\Http\Requests\FuaAtencionRequest;
use Modules\SISPRO\Http\Requests\FuaVerifyCuentaRequest;
use Modules\SISPRO\Http\Resources\FuaAtencionResource;
use Modules\SISPRO\Http\Resources\FuaAtencionShowResource;
use Modules\SISPRO\Models\FuaAtencion;

class FuaAtencionController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [

        ]);

        $data = FuaAtencion::query()
        ->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function($q) use($request) {
            return $q->whereHas('Atencion', function($q) use($request) {
                return $q->where('IdCuentaAtencion', $request->BuscarTexto);
            });
        })
        ->when($request->BuscarPor=='NroDocumento' && $request->BuscarTexto, function($q) use($request) {
            return $q->where('NumeroDocumento', $request->BuscarTexto);
        })
        ->when($request->BuscarPor=='NroHistoria' && $request->BuscarTexto, function($q) use($request) {
            return $q->where('NumeroHistoria', $request->BuscarTexto);
        })
        ->when($request->BuscarPor=='ApellidosNombres' && $request->BuscarTexto, function($query) use($request){
            return $query->whereHas('Atencion.Paciente', function($query) use($request){
                $ApellidosNombres = str_replace(" ", "", $request->BuscarTexto);
                return $query->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$ApellidosNombres%'");
            });
        })
        ->paginate($request->itemsPerPage?? 10);

        return FuaAtencionResource::collection($data);
    }

    public function store(FuaAtencionRequest $request)
    {
        DB::beginTransaction();
        try {
            $fuaAtencion = (new FuaAtencion())->saveData($request);
            // return new FuaAtencionResource($fuaAtencion);
            DB::commit();
            return new FuaAtencionResource($fuaAtencion);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(FuaAtencionRequest $request, FuaAtencion $fuaAtencion)
    {
        DB::beginTransaction();
        try {
            $fuaAtencion->saveData($request);
            // return new FuaAtencionResource($fuaAtencion);
            DB::commit();
            return new FuaAtencionResource($fuaAtencion);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(FuaAtencion $fuaAtencion )
    {
        return new FuaAtencionShowResource($fuaAtencion);
    }

    public function destroy(FuaAtencion $fuaAtencion)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $fuaAtencion->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function report(FuaAtencion $fuaAtencion)
    {
        $path = $fuaAtencion->fileExcel();
        // Obtener el nombre del archivo
        $filename = basename($path);

        // Obtener el tipo MIME del archivo
        $mimetype = mime_content_type($path);

         // Devolver el archivo como respuesta HTTP al navegador
        return response()->file($path, [
            'Content-Type' => $mimetype,
            'Content-Disposition' => 'inline; filename="' . $filename . '"'
        ]);
    }

    public function verifyCuenta(FuaVerifyCuentaRequest $request)
    {
        $atencion = AtencionTmp::where('IdCuentaAtencion', $request->IdCuenta)
        ->with([
            'RecetasFarm.Detalles.Item',
            'RecetasFarm.Detalles.Diagnostico',

            'RecetasServ.Detalles.Item',
            'RecetasServ.Detalles.Diagnostico',

            // Para consulta externa
            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx',

            'RecetasDetallesFarm.Item',
            'RecetasDetallesFarm.Diagnostico',
            'RecetasDetallesServ.Item',
            'RecetasDetallesServ.Diagnostico',
            'RecetasDetallesServ.Receta.PuntoCarga',

            // Para emergencia y hospitalizacion (evolucion)
            'EvolucionDiagnosticos.Diagnostico',

            'EvolucionRecetasFarm.Detalles.Item',
            'EvolucionRecetasFarm.Detalles.Diagnostico',
            'EvolucionRecetasServ.Detalles.Item',
            'EvolucionRecetasServ.Detalles.Diagnostico',
            'EvolucionRecetasServ.PuntoCarga',
        ])
        ->first();

        $fuaAtencion = $atencion->build();

        // dd('aki', $fuaAtencion->toArray());

        return new FuaAtencionShowResource($fuaAtencion);
        // return new AtencionDatosFuaResource($atencion);
    }
}
