<?php

namespace App\Http\Controllers\Laboratorio;
use App\Http\Controllers\Controller;

use App\Http\Requests\ExamenPlantillaRequest;
use App\Http\Requests\ExamenPlantillaUpdateRequest;
use App\Models\Auditoria;
use App\Models\Examen;
use App\Models\ExamenPlantilla;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ExamenPlantillaController extends Controller
{
    public function index()
    {
        $examenplantillas = ExamenPlantilla::
        select('IdExamenPlantilla','Descripcion','ExamenPlantillas.Estado','FechaCreacion','AreasLaboratorio.Nombre','ExamenPlantillas.IdAreaLaboratorio')
        ->leftJoin('AreasLaboratorio','ExamenPlantillas.IdAreaLaboratorio','=','AreasLaboratorio.IdAreaLaboratorio')
        //->where('ExamenPlantillas.Estado','Activo')
        ->withCount('pruebas')->get();

        if (!$examenplantillas->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'examenplantillas' => $examenplantillas];
        }

        return ['status' => 200, 'message' => 'No se encuentran plantillas registradas', 'examenplantillas' => $examenplantillas];
    }
    public function listarSelect()
    {
        $examenplantillas = Cache::rememberForever('OL.ExamePlantillaListarSelect', function () {
            return ExamenPlantilla::select('IdExamenPlantilla', 'Descripcion','IdAreaLaboratorio')->where('Estado', 'Activo')->get();
        });

        if (!$examenplantillas->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'examenplantillas' => $examenplantillas];
        }

        return ['status' => 200, 'message' => 'No se encuentran plantillas registradas', 'examenplantillas' => $examenplantillas];
    }
    public function store(ExamenPlantillaRequest $request)
    {
        $examenPlantilla = ExamenPlantilla::create([
            'Descripcion'       => $request['Descripcion'],
            'IdAreaLaboratorio' => $request['IdAreaLaboratorio'],
            'Estado'            => $request['Estado'],
        ]);
        Auditoria::Registrar($request->IdEmpleado, 'ExamenPlantillas', 'Registrar', $examenPlantilla->IdExamenPlantilla);
        Cache::forget('OL.ExamePlantillaListarSelect');
        return ['status' => 200, 'message' => 'Creado con exito'];
    }
    /**
     * Edita un registro de base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(ExamenPlantillaUpdateRequest $request)
    {
        ExamenPlantilla::where('IdExamenPlantilla', $request['IdExamenPlantilla'])->update([
            'Descripcion' => $request['Descripcion'],
            'IdAreaLaboratorio' => $request['IdAreaLaboratorio'],
            'Estado'            => $request['Estado'],
        ]);
        Auditoria::Registrar($request->IdEmpleado, 'ExamenPlantillas', 'Actualizar', $request['IdExamenPlantilla']);
        Cache::forget('OL.ExamePlantillaListarSelect');
        return ['status' => 200, 'message' => 'Editado con exito'];
    }
    /**
     * Edita un registro de base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function sincronizarItems(Request $request)
    {
        try {
            $examenplantillas = ExamenPlantilla::find($request['IdExamenPlantilla']);
            $examenplantillas->pruebas()->sync($request['ItemsPlantilla']);

            return ['status' => 200, 'message' => 'Items sincronizados'];
        } catch (\Throwable $th) {
            Cache::forget('OL.ExamePlantillaListarSelect');
            return ['status' => 200, 'message' => $th];
        }
    }

    public function listarSinExamenesDeOrdenLaboratorio(Request $request)
    {
        $idOrden = $request->IdOrdenLaboratorio;
        $excluir =   Examen::where('IdOrdenLaboratorio', $idOrden)->pluck('Descripcion');
        $resultado =   ExamenPlantilla::select('IdExamenPlantilla','Descripcion','IdAreaLaboratorio')->where('ExamenPlantillas.Estado','Activo')
                       ->whereNotIn('Descripcion',$excluir)->get();

        if (!$resultado->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado];
        } else {
            return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado];
        }
    }
    public function listarPorIdOrdenLaboratorio(Request $request)
    {
        $idOrden = $request->IdOrdenLaboratorio;
        $examensOrden = Examen::where('IdOrdenLaboratorio', $idOrden)->pluck('Descripcion');
        $resultado = ExamenPlantilla::select('ExamenPlantillas.IdExamenPlantilla','ExamenPlantillas.Descripcion','ExamenPlantillas.IdAreaLaboratorio','e.IdEmpleadoValido')
                     ->join("Examenes as e", "e.Descripcion", "=", "ExamenPlantillas.Descripcion")
                     ->where([['ExamenPlantillas.Estado','Activo'],['e.IdOrdenLaboratorio',$idOrden]])
                     //->whereIn('ExamenPlantillas.Descripcion',$examensOrden)
                     ->get();

        if (!$resultado->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado];
        } else {
            return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado];
        }
    }
}
