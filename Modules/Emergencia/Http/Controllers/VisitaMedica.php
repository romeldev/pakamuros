<?php

namespace Modules\Emergencia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\VisitaMedicaRequest;

class VisitaMedicaController extends Controller
{
    public function index(Request $request)
    {
        $data = VisitaMedica::all();
        return $data;
    }

    public function store(VisitaMedicaRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            
            DB::connection('sigh')->commit();
            // return new VisitaMedicaResource($visitaMedica);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(VisitaMedicaRequest $request, VisitaMedicaAdmin $visitaMedica)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $visitaMedica->saveData($request);
            // return new VisitaMedicaResource($visitaMedica);
            DB::connection('sigh')->commit();
            return new VisitaMedicaResource($visitaMedica);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(VisitaMedica $visitaMedica)
    {
        $data = new VisitaMedicaFormResource($visitaMedica);
        return $data;
    }

    public function showInConsulta(VisitaMedica $visitaMedica)
    {
        return new VisitaMedicaShowInConsultaResource($visitaMedica);
    }

    public function showInAlta(VisitaMedica $visitaMedica)
    {
        $visitaMedica->load([
            'paciente',
            'diagnosticosEgreso.diagnostico',
            'diagnosticosEgreso.subClasificacionDx',
            'diagnosticosEgreso.ordenDx',
        ]);
        return new VisitaMedicaAltaResource($visitaMedica);
    }

    public function destroy($id)
    {
        dd('destroy', $id);
    }
}
