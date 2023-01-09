<?php

namespace Modules\Laboratorio\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Laboratorio\Models\InterLabCabecera;
use Modules\Laboratorio\Models\InterLabDetalle;

class InterfazadoController extends Controller
{
    public function store(Request $request){
        //dd($request->all());
        try {
            DB::beginTransaction();
            $cab = InterLabCabecera::create($request->all());
            $detalles = $request->detalles;
            foreach ($detalles as $key => $det) {
                $det['identificador'] = $cab->identificador;
                $data = InterLabDetalle::create($det);
            }
            $cab->load('detalles');
            DB::commit();
            return response()->json($cab);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json($th,500);
        };
    }

    public function update(Request $request, $id){
        $data = InterLabDetalle::find($id);
        $data->update($request->all());
        return response()->json($data);
    }
}
