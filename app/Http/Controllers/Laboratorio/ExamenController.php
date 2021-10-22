<?php

namespace App\Http\Controllers\Laboratorio;

use App\Events\Laboratorio\OrdenEvent;
use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\Examen;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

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
            ->get()->groupBy('areaLaboratorio.Nombre');
            return $agrupados;
        });

        if (!$examenes->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'examenes' => $examenes];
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
            Auditoria::Registrar($request->IdEmpleado, 'Examenes', 'Validar', $examen->IdExamen);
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
            Auditoria::Registrar($request->IdEmpleado, 'Examenes', 'Verificar', $examen->IdExamen);
        } catch (\Throwable $th) {
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        Cache::forget('OL.ExamenesPorIdOL.' . $examen->IdOrdenLaboratorio);
        $orden = new OrdenLaboratorioController;
        $orden->verificarEstado($examen->IdOrdenLaboratorio,$request->IdEmpleado);
        return ['status' => 200, 'message' => 'Verificado con exito'];
    }
}
