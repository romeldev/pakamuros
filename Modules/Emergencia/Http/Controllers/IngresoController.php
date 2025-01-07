<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Ticket;
use App\SIGH\Models\Common\Auditoria;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\Emergencia\Http\Requests\IngresoRequest;
use Modules\Emergencia\Http\Resources\IngresoAdmisionResource;
use Modules\Emergencia\Http\Resources\IngresoResource;
use Modules\Emergencia\Models\Ingreso;
use Illuminate\Support\Facades\Validator;


class IngresoController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Fecha' => 'date',
            'IdTriaje' => 'nullable|integer',
            'IdIngreso' => 'nullable|integer',
            'NroDocumento' => 'nullable|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $itemsPerPage = $request->itemsPerPage?? -1;

        $query = Ingreso::with([
            'ServicioTriaje',
            'OrigenAtencion',
            'DocIdentidad',
            'FiliacionSis',
            'SignosVitales',
            'SisFiliacion',
            
            'Triaje.Atencion.EstanciaActual.Servicio',
            'Triaje.Atencion.EstanciaActual.MedicoRecibe.Empleado',
        ])
        ->when($request->IdServicioTriaje, function($query) use($request){
            return $query->where('IdServicioTriaje', $request->IdServicioTriaje);
        })
        ->when($request->IdTriaje, function($query) use($request){
            return $query->whereHas('Triaje', function($query) use($request) {
                return $query->where('IdTriaje', $request->IdTriaje);
            });
        })
        ->when($request->IdIngreso, function($query) use($request){
            return $query->where('IdIngreso', $request->IdIngreso);
        })
        ->when($request->NroDocumento, function($query) use($request){
            return $query->where('NroDocumento', $request->NroDocumento);
        })
        ->when($request->Fecha, function($query) use($request){
            return $query->whereDate('FechaRegistro', $request->Fecha);
        })
        ->when($request->ApellidosNombres, function($query) use($request){
            $ApellidosNombres = str_replace(" ", "", $request->ApellidosNombres);
            return $query->whereRaw("REPLACE( CONCAT(ApellidoPaterno, ApellidoMaterno, Nombres), ' ', '') LIKE '%$ApellidosNombres%'");
        })
        ;

        $data = $query->latest('FechaCreacion')->paginate($itemsPerPage);

        return IngresoResource::collection($data);
    }

    public function store(IngresoRequest $request)
    {
        DB::beginTransaction();
        try {
            $ingreso = (new Ingreso())->saveData($request);
            $x = Auditoria::Agregar(auth()->id(), Auditoria::AGREGAR, $ingreso->IdIngreso, Ingreso::tableName(), deviceName(), $ingreso->toArray());
            // return new IngresoResource($ingreso);
            DB::commit();
            return new IngresoResource($ingreso);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(IngresoRequest $request, Ingreso $ingreso)
    {
        DB::beginTransaction();
        try {
            $ingreso->saveData($request);
            Auditoria::Agregar(auth()->id(), Auditoria::MODIFICAR, $ingreso->IdIngreso, Ingreso::tableName(), deviceName(), $ingreso->toArray());
            // return new IngresoResource($ingreso);
            DB::commit();
            return new IngresoResource($ingreso);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Ingreso $ingreso)
    {
        return new IngresoResource($ingreso);
    }

    public function destroy(Ingreso $ingreso)
    {
        DB::connection()->beginTransaction();
        try {
            $payload = Ingreso::find($ingreso->IdIngreso)->load(['signosVitales', 'triaje.triajeDiagnosticos'])->toArray();
            $deleted = $ingreso->deleteData();
            Auditoria::Agregar(auth()->id(), Auditoria::ELIMINAR, $ingreso->IdIngreso, Ingreso::tableName(), deviceName(), $payload);
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function ticket(Ingreso $ingreso)
    {
        $view = view('emergencia::tickets.ingreso', compact('ingreso'));
        // return $view;
        return Ticket::generate($view, 76, null, 'Triaje.pdf');
    }
}
