<?php

namespace Modules\Obstetricia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\SIGH\Models\Common\Auditoria;
use Modules\Obstetricia\Models\Turno;
use Modules\Obstetricia\Models\ObsPatologico;
use Modules\Obstetricia\Models\BalanceHidrico;
use Modules\Obstetricia\Models\ObsFisiologico;
use Modules\Obstetricia\Models\ObsHabitoNocivo;
use Modules\Obstetricia\Models\ObsDatosGeneralesPaciente;
use Modules\Obstetricia\Http\Requests\BalanceHidricoRequest;
use Modules\Obstetricia\Http\Resources\BalanceHidricoResource;
use Modules\Obstetricia\Http\Requests\BalanceHidricoDestroyRequest;

class AntecedentesObstetricosController extends Controller
{
    public function index(Request $request) {}

    public function store(BalanceHidricoRequest $request) {}

    public function destroy(BalanceHidricoDestroyRequest $request, BalanceHidrico $bHidrico) {}
    public function registrarDatosPatologicos(Request $request)
    {
        DB::beginTransaction();
        try {
            $datosPatologicos = ObsPatologico::where('IdPatologico', $request->IdPatologico)->first();
            // Si no existe, se crea un nuevo objeto
            if (!$datosPatologicos) {
                $datosPatologicos = new ObsPatologico();
            }
            $datosPatologicos->IdAtencion = $request->IdAtencion;
            $datosPatologicos->IdPaciente = $request->IdPaciente;
            $datosPatologicos->Hipertension = $request->Hipertension;
            $datosPatologicos->Diabetes = $request->Diabetes;
            $datosPatologicos->Tuberculosis = $request->Tuberculosis;
            $datosPatologicos->Convulsiones = $request->Convulsiones;
            $datosPatologicos->Varices = $request->Varices;
            $datosPatologicos->TransSangui = $request->TransSangui;
            $datosPatologicos->Alergias = $request->Alergias;
            $datosPatologicos->Hepatitis = $request->Hepatitis;
            $datosPatologicos->Hoapitalizaciones = $request->Hoapitalizaciones;
            $datosPatologicos->IntervencionesQX = $request->IntervencionesQX;
            $datosPatologicos->Otros = $request->Otros;
            $datosPatologicos->FechaRegistro = now(); // ← usa la fecha actual si no viene del request
            $datosPatologicos->IdResponsable = $request->IdResponsable;
            $datosPatologicos->save();
            DB::commit();
            return response()->json($datosPatologicos, 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function registrarDatosFisiologicos(Request $request)
    {
        DB::beginTransaction();
        try {
            $datosFisiologicos = ObsFisiologico::where('IdFisiologico', $request->IdFisiologico)->first();
            // Si no existe, se crea un nuevo objeto
            if (!$datosFisiologicos) {
                $datosFisiologicos = new ObsFisiologico();
            }
            $datosFisiologicos->IdAtencion = $request->IdAtencion;
            $datosFisiologicos->IdPaciente = $request->IdPaciente;
            $datosFisiologicos->Menarquia = $request->Menarquia;;
            $datosFisiologicos->RegimenCatamenial = $request->RegimenCatamenial;;
            $datosFisiologicos->Dismenorrea = $request->Dismenorrea;;
            $datosFisiologicos->Disparunia = $request->Disparunia;;
            $datosFisiologicos->Colporragia = $request->Colporragia;;
            $datosFisiologicos->PRelacionSexual = $request->PRelacionSexual;;
            $datosFisiologicos->ParejaSexual = $request->ParejaSexual;;
            $datosFisiologicos->URelacionSexual = $request->URelacionSexual;;
            $datosFisiologicos->MetodosAnticonceptivos = $request->MetodosAnticonceptivos;;
            $datosFisiologicos->VacunaAntitetanica = $request->VacunaAntitetanica;;
            $datosFisiologicos->Papanicolau = $request->Papanicolau;
            $datosFisiologicos->FechaRegistro = now(); // ← usa la fecha actual si no viene del request
            $datosFisiologicos->IdResponsable = $request->IdResponsable;
            $datosFisiologicos->save();
            DB::commit();
            return response()->json($datosFisiologicos, 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function registrarDatosGeneralesPaciente(Request $request)
    {
        DB::beginTransaction();
        try {
            // Guardar o actualizar datos generales del paciente
            $datosGenerales = ObsDatosGeneralesPaciente::where('IdDatoGeneralPaciente', $request->IdDatoGeneralPaciente)->first();
            if (!$datosGenerales) {
                $datosGenerales = new ObsDatosGeneralesPaciente();
            }
            $datosGenerales->IdPaciente = $request->IdPaciente;
            $datosGenerales->IdGradoInstruccionPaciente = $request->IdGradoInstruccionPaciente;
            $datosGenerales->IdGradoInstruccionPareja = $request->IdGradoInstruccionPareja;
            $datosGenerales->IdTipoOcupacionPaciente = $request->IdTipoOcupacionPaciente;
            $datosGenerales->IdTipoOcupacionPareja = $request->IdTipoOcupacionPareja;
            $datosGenerales->EdadPareja = $request->EdadPareja;
            $datosGenerales->DatosFamiliares = $request->DatosFamiliares;
            $datosGenerales->DatosEconomicos = $request->DatosEconomicos;
            $datosGenerales->FechaRegistro = now();
            $datosGenerales->IdResponsable = $request->IdResponsable;
            $datosGenerales->save();

            // ➕ Guardar o actualizar datos de hábitos nocivos
            $habito = ObsHabitoNocivo::where('IdHabitoNocivo', $request->IdHabitoNocivo)->first();
            if (!$habito) {
                $habito = new ObsHabitoNocivo();
            }
            $habito->IdPaciente = $request->IdPaciente;
            $habito->IdAtencion = $request->IdAtencion;
            $habito->Tabaco = $request->Tabaco;
            $habito->Cafe = $request->Cafe;
            $habito->Alcohol = $request->Alcohol;
            $habito->Drogas = $request->Drogas; // o el nombre real del campo
            $habito->FechaRegistro = now();
            $habito->IdResponsable = $request->IdResponsable;
            $habito->save();

            DB::commit();

            return response()->json([
                'generales' => $datosGenerales,
                'habitos' => $habito
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // public function obtenerDatosPatologicos($idAtencion)
    // {
    //     // Buscar datos patológicos
    //     $datosPatologicos = ObsPatologico::where('IdAtencion', $idAtencion)->first();
    //     // Buscar datos fisiológicos
    //     $datosFisiologicos = ObsFisiologico::where('IdAtencion', $idAtencion)->first();
    //     return response()->json([
    //         'patologicos' => $datosPatologicos,
    //         'fisiologicos' => $datosFisiologicos
    //     ]);
    // }
    // public function obtenerDatosPatologicos($idAtencion)
    // {
    //     // Buscar datos patológicos
    //     $datosPatologicos = ObsPatologico::where('IdAtencion', $idAtencion)->first();
    //     // Buscar datos fisiológicos
    //     $datosFisiologicos = ObsFisiologico::where('IdAtencion', $idAtencion)->first();
    //     // Obtener el IdPaciente desde cualquiera de los dos modelos (si existe)
    //     $idPaciente = $datosPatologicos->IdPaciente ?? $datosFisiologicos->IdPaciente ?? null;

    //     // Buscar datos generales del paciente si se pudo obtener IdPaciente
    //     $datosGenerales = null;
    //     if ($idPaciente) {
    //         $datosGenerales = ObsDatosGeneralesPaciente::where('IdPaciente', $idPaciente)->first();
    //     }

    //     return response()->json([
    //         'patologicos' => $datosPatologicos,
    //         'fisiologicos' => $datosFisiologicos,
    //         'generales'    => $datosGenerales
    //     ]);
    // }
    public function obtenerDatosPatologicos($idAtencion,  $idPaciente)
    {
        // Buscar datos patológicos
        $datosPatologicos = ObsPatologico::where('IdAtencion', $idAtencion)->first();
        // Buscar datos fisiológicos
        $datosFisiologicos = ObsFisiologico::where('IdAtencion', $idAtencion)->first();
        // Buscar hábitos nocivos por IdAtencion
        $habitosNocivos = ObsHabitoNocivo::where('IdAtencion', $idAtencion)->first();
        // Obtener el IdPaciente desde alguno de los modelos (por si necesitas datos generales)
        $datosGenerales = ObsDatosGeneralesPaciente::where('IdPaciente', $idPaciente)->first();
        return response()->json([
            'patologicos'     => $datosPatologicos,
            'fisiologicos'    => $datosFisiologicos,
            'generales'       => $datosGenerales,
            'habitosNocivos'  => $habitosNocivos,
        ]);
    }
}
