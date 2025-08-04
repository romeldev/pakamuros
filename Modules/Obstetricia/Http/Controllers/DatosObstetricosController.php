<?php

namespace Modules\Obstetricia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Modules\Obstetricia\Models\DatoObstetrico;

class DatosObstetricosController extends Controller
{
    public function index(Request $request) {}

    public function registrarDatosObstetricos(Request $request)
    {
        //  dd($request);
        DB::beginTransaction();
        try {
            $datosObstetricos = DatoObstetrico::where('IdDatoObstetrico', $request->IdDatoObstetrico)->first();
            // Si no existe, se crea un nuevo objeto
            if (!$datosObstetricos) {
                $datosObstetricos = new DatoObstetrico();
            }
            $datosObstetricos->IdAtencion = $request->IdAtencion;
            $datosObstetricos->IdPaciente = $request->IdPaciente;
            $datosObstetricos->IdCondicionMaterna = $request->IdCondicionMaterna;
            $datosObstetricos->FechaUltimaMenstruacion = $request->FechaUltimaMenstruacion;
            $datosObstetricos->EdadGestacionalSemanas = $request->EdadGestacionalSemanas;
            $datosObstetricos->EdadGestacionalDias = $request->EdadGestacionalDias;
            $datosObstetricos->FechaProbableParto = $request->FechaProbableParto;
            $datosObstetricos->NroPartos = $request->NroPartos;
            $datosObstetricos->NroCesareas = $request->NroCesareas;
            $datosObstetricos->Gesta = $request->Gesta;
            $datosObstetricos->Paridad = $request->Paridad;
            $datosObstetricos->FechaUltimaParto = $request->FechaUltimaParto;
            $datosObstetricos->AntecedentesObstetricosImportantes = $request->AntecedentesObstetricosImportantes;
            $datosObstetricos->FechaRegistro = now(); // ← usa la fecha actual si no viene del request
            $datosObstetricos->IdResponsable = $request->IdResponsable;
            $datosObstetricos->save();

            DB::connection("sqlsrv_sigh")->table('Pacientes')
                ->where('IdPaciente', $request->IdPaciente)
                ->update(['IdCondicionMaterna' => $request->IdCondicionMaterna]);

            DB::commit();
            return response()->json($datosObstetricos, 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function obtenerDatosObstetricos($idAtencion)
    {
        $datos = DatoObstetrico::with('condicionMaterna', 'paciente')  // Carga la relación
            ->where('IdAtencion', $idAtencion)
            ->first();

        return response()->json($datos);
    }
}
