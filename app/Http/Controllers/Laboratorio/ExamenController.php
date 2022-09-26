<?php

namespace App\Http\Controllers\Laboratorio;

use App\Events\Laboratorio\OrdenEvent;
use App\Http\Controllers\Controller;
use App\Http\Resources\LabResources\ExamGrupedResource;
use App\Models\Auditoria;
use App\Models\Examen;
use App\Models\OrdenLaboratorio;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ExamenController extends Controller
{
    public function listarConPruebasPorIdOrdenLaboratorio(Request $request)
    {
        $idOrden = $request->IdOrdenLaboratorio;
        $key = 'OL.ExamenesPorIdOL.'.$idOrden;
        $examenes =   Cache::remember($key, 180, function () use($idOrden) {
            $agrupados = Examen::where([['IdOrdenLaboratorio', $idOrden],['examen_id', '=', null]])
            ->with(['pruebas','areaLaboratorio','empleadoValido'=> function ($query) {
                $query->select('IdEmpleado', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombres');
            }])->withCount('pruebas')
            ->orderBy('prioridad','DESC')
            ->orderBy('IdExamen','ASC')
            ->get()->groupBy('areaLaboratorio.Nombre');
            return $agrupados;
        });
        $temp = ExamGrupedResource::collection($examenes);
        //dd($temp);
        $created_at = DB::table('OrdenesLaboratorio')->where('IdOrdenLaboratorio',$request->IdOrdenLaboratorio)->pluck('FechaCreacion')->first();

        if (!$examenes->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'examenes' => $temp,'created_at' => $created_at];
        } else {
            return ['status' => 200, 'message' => 'OK', 'examenes' => $examenes];
        }
    }
    public function validarExamen(Examen $examen,Request $request)
    {
        try {
            $examen->IdEmpleadoValido = $request->IdEmpleado;
            $date = Carbon::now();
            $examen->FechaValidacion = $date->format('Y-m-d');
            $examen->HoraValidacion = $date->format('H:i');
            $examen->save();
            Auditoria::Registrar($request->IdEmpleado, 'Examenes', 'Validar', $examen->IdExamen,json_encode(['clave_e' => $examen->clave_e]));
        } catch (\Throwable $th) {
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        Cache::forget('OL.ExamenesPorIdOL.' . $examen->IdOrdenLaboratorio);
        $orden = new OrdenLaboratorioController;
        $orden->verificarEstado($examen->IdOrdenLaboratorio,$request->IdEmpleado);
        return ['status' => 200, 'message' => 'Validado con exito'];
    }
    public function verificarExamen(Examen $examen,Request $request)
    {
        try {
            $date = Carbon::now();
            $examen->IdEmpleadoVerifico = $request->IdEmpleado;
            $examen->FechaVerificacion = $date;
            $examen->save();
            Auditoria::Registrar($request->IdEmpleado, 'Examenes', 'Verificar', $examen->IdExamen,json_encode(['clave_e' => $examen->clave_e]));
        } catch (\Throwable $th) {
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        Cache::forget('OL.ExamenesPorIdOL.' . $examen->IdOrdenLaboratorio);
        $orden = new OrdenLaboratorioController;
        $orden->verificarEstado($examen->IdOrdenLaboratorio,$request->IdEmpleado);
        return ['status' => 200, 'message' => 'Verificado con exito'];
    }
}
