<?php

namespace Modules\Laboratorio\Http\Controllers;

use App\Http\Resources\LabResources\ExamResource;
use App\Models\Examen;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Laboratorio\Models\InterLabCabecera;
use Modules\Laboratorio\Models\InterLabDetalle;

class InterfazadoController extends Controller
{
    public function store(Request $request)
    {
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
            return response()->json($th, 500);
        };
    }

    public function update(Request $request, $id)
    {
        $data = InterLabDetalle::find($id);
        $data->update($request->all());
        return response()->json($data);
    }

    public function fecth_resultados(Examen $examen)
    {
        $pruebas = $examen->pruebas;
        $cab = InterLabCabecera::where('num_orden', $examen->IdOrdenLaboratorio)->with('detalles')->first();
        $detalles = $cab->detalles;
        $detalles->each(function ($item, $key) use ($pruebas) {
            $pruebas->each(function ($prueba, $key) use ($item) {
                $plantilla = $prueba->parentvalrefdet;
                if ($plantilla->Descripcion == $item->item && $plantilla->Medida == $item->und && strlen($item->itemResultado) > 0) {
                    $prueba->Resultado = $item->itemResultado;
                    $prueba->save();
                }
            });
        });

        Cache::forget('OL.ExamenesPorIdOL.' . $examen->IdOrdenLaboratorio);
        $examen->fresh();
        return response()->json(new ExamResource($examen));
    }
}
