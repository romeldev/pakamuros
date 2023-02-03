<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Ticket;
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
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $itemsPerPage = $request->itemsPerPage?? -1;

        $query = Ingreso::with([
            'ServicioTriaje',
            'OrigenAtencion',
            'DocIdentidad',
            'FiliacionSis',
            'signosVitales',
            'triaje',
            'sisFiliacion',
        ]);

        $request->IdTriaje && $query->where('IdTriaje', $request->IdTriaje);
        $request->Fecha && $query->whereDate('FechaCreacion', '=', $request->Fecha);
        $request->NroDocumento && $query->where('NroDocumento', $request->NroDocumento);

        if($request->ApellidosNombres){
            $ApellidosNombres = str_replace(" ", "", $request->ApellidosNombres);
            $query->whereRaw("REPLACE( CONCAT(ApellidoPaterno, ApellidoMaterno, Nombres), ' ', '') LIKE '%$ApellidosNombres%'");
        }
        $data = $query->latest('FechaCreacion')->paginate($itemsPerPage);

        return IngresoResource::collection($data);
    }

    public function store(IngresoRequest $request)
    {
        DB::beginTransaction();
        try {
            $ingreso = (new Ingreso())->saveData($request);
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
            $deleted = $ingreso->deleteData();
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
