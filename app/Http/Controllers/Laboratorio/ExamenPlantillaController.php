<?php

namespace App\Http\Controllers\Laboratorio;

use App\Http\Controllers\Controller;

use App\Http\Requests\ExamenPlantillaRequest;
use App\Http\Requests\ExamenPlantillaUpdateRequest;
use App\Models\Auditoria;
use App\Models\Examen;
use App\Models\ExamenPlantilla;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Cache;

class ExamenPlantillaController extends Controller
{
    public function index()
    {
        $examenplantillas = ExamenPlantilla::select('ExamenPlantillas.*', 'AreasLaboratorio.Nombre')
            ->leftJoin('AreasLaboratorio', 'ExamenPlantillas.IdAreaLaboratorio', '=', 'AreasLaboratorio.IdAreaLaboratorio')
            //->without('subexamenes')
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
            return ExamenPlantilla::select('IdExamenPlantilla', 'Descripcion', 'IdAreaLaboratorio', 'child', 'prioridad', 'custom_view')->without('subexamenes')->where([['Estado', 'Activo'], ['ExamenPlantilla_id', '=', null]])->get();
        });

        if (!$examenplantillas->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'examenplantillas' => $examenplantillas];
        }

        return ['status' => 200, 'message' => 'No se encuentran plantillas registradas', 'examenplantillas' => $examenplantillas];
    }
    public function listarPadreSelect()
    {
        try {
            $resultado = ExamenPlantilla::select('IdExamenPlantilla', 'Descripcion', 'IdAreaLaboratorio', 'child', 'custom_view')->without('subexamenes')->where([['Estado', 'Activo'], ['child', '=', false]])->get();
        } catch (Exception $e) {
            return ['status' => 500, 'message' => $e->getMessage(), 'resultado' => ''];
        }

        if (!$resultado->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado];
        }

        return ['status' => 200, 'message' => 'OK', 'resultado' => []];
    }
    public function store(ExamenPlantillaRequest $request)
    {
        if ($request['custom_view'] != NULL) {
            if (view()->exists('pdf.laboratorio.custom_view.' . $request['custom_view'])) {
            } else {
                throw new Exception("La plantilla que ingreso no se encuentra registrada");
            }
        }

        $examenPlantilla = ExamenPlantilla::create([
            'Descripcion'                => $request['Descripcion'],
            'IdAreaLaboratorio'          => $request['IdAreaLaboratorio'],
            'Estado'                     => $request['Estado'],
            'child'                      => $request['child'],
            'ExamenPlantilla_id'         => $request['ExamenPlantilla_id'],
            'prioridad'                  => $request['prioridad'],
            'custom_view'                => $request['custom_view'],
        ]);
        Auditoria::Registrar($request->IdEmpleado, 'ExamenPlantillas', 'Registrar', $examenPlantilla->IdExamenPlantilla,$request['Descripcion']);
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
        if ($request['custom_view'] != NULL) {
            if (view()->exists('pdf.laboratorio.custom_view.' . $request['custom_view'])) {
            } else {
                throw new Exception("La plantilla que ingreso no se encuentra registrada");
            }
        }

        ExamenPlantilla::where('IdExamenPlantilla', $request['IdExamenPlantilla'])->update([
            'Descripcion' => $request['Descripcion'],
            'IdAreaLaboratorio' => $request['IdAreaLaboratorio'],
            'Estado'            => $request['Estado'],
            'child'            => $request['child'],
            'ExamenPlantilla_id'            => $request['ExamenPlantilla_id'],
            'prioridad'                  => $request['prioridad'],
            'custom_view'                => $request['custom_view'],
        ]);
        Auditoria::Registrar($request->IdEmpleado, 'ExamenPlantillas', 'Actualizar', $request['IdExamenPlantilla'],$request['Descripcion']);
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
        $resultado =   ExamenPlantilla::select('IdExamenPlantilla', 'Descripcion', 'IdAreaLaboratorio', 'child', 'prioridad', 'custom_view')->without('subexamenes')->where([['Estado', 'Activo'], ['ExamenPlantilla_id', '=', null]])
            ->whereNotIn('Descripcion', $excluir)->get();

        if (!$resultado->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado];
        } else {
            return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado];
        }
    }
    public function listarPorIdOrdenLaboratorio(Request $request)
    {
        $idOrden = $request->IdOrdenLaboratorio;
        //$examensOrden = Examen::where('IdOrdenLaboratorio', $idOrden)->pluck('Descripcion');
        $resultado = ExamenPlantilla::select('ExamenPlantillas.IdExamenPlantilla', 'ExamenPlantillas.Descripcion', 'ExamenPlantillas.IdAreaLaboratorio', 'e.IdEmpleadoValido', 'e.child', 'e.IdOrdenLaboratorio', 'e.prioridad', 'e.custom_view', 'e.clave_e')
            ->join("Examenes as e", "e.Descripcion", "=", "ExamenPlantillas.Descripcion")
            ->without('subexamenes')
            ->where([['ExamenPlantillas.Estado', 'Activo'], ['ExamenPlantilla_id', '=', null], ['e.IdOrdenLaboratorio', $idOrden]])
            //->whereIn('ExamenPlantillas.Descripcion',$examensOrden)
            ->get();

        if (!$resultado->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado];
        } else {
            return ['status' => 200, 'message' => 'OK', 'resultado' => $resultado];
        }
    }
}
