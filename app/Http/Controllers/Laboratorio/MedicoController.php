<?php

namespace App\Http\Controllers\Laboratorio;
use App\Http\Controllers\Controller;
use App\Models\Medico;
use Illuminate\Support\Facades\DB;

class MedicoController extends Controller
{
    public function listar()
    {
        $medicos = Medico::join("Empleados as e", "e.IdEmpleado", "=", "Medicos.IdEmpleado")
        //->where('Medicos.carpet_id', 2)
        ->select(
            "Medicos.IdMedico",
            "Medicos.Colegiatura",
            "Medicos.IdEmpleado",
            "Medicos.LoteHIS",
            "Medicos.idColegioHIS",
            "Medicos.rne",
            DB::raw("e.ApellidoPaterno + ' ' + e.ApellidoMaterno + ' '+ e.Nombres+' - '+Medicos.Colegiatura AS ApellidosNombres")
        )
        ->get();

        if (!$medicos->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'medicos' => $medicos];
        }

        return ['status' => 200, 'message' => 'No se encuentran registros', 'medicos' => $medicos];
    }
}
