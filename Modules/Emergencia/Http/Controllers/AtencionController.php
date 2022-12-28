<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionEmergencia;
use App\SIGH\Negocios\AltaAdmin;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\AltaRequest;
use Modules\Emergencia\Http\Resources\AnamnesisResource;
use Modules\Emergencia\Http\Resources\AtencionAltaResource;
use Modules\Emergencia\Http\Resources\AtencionEnRecetaResource;
use Modules\Emergencia\Http\Resources\AtencionFormResource;
use Modules\Emergencia\Http\Resources\AtencionInfoResource;
use Modules\Emergencia\Http\Resources\AtencionResource;
use Modules\Emergencia\Http\Resources\AtencionShowInConsultaResource;
use Modules\Emergencia\Http\Resources\EstanciasInfoResource;
use Modules\Emergencia\Http\Resources\TriajeShowResource;
use Modules\Emergencia\Models\Triaje;

class AtencionController extends Controller
{
    public function index(Request $request)
    {
        $query = Atencion::with([
            'FuenteFinanciamiento',
            'ServicioEgreso',
            'Paciente.tipoNumeracion',
            'estancias'
        ])
        ->where('IdTipoServicio', [2, 4]) //emergencia
        ->where('EsPacienteExterno', '<>', 1);

        if($Fecha = $request->Fecha){
            $query->whereDate('FechaIngreso', $Fecha);
        }

        if($IdServicio = $request->IdServicio){
            $query->where('IdServicioEgreso', $IdServicio);
        }
        if($NroCuenta = $request->NroCuenta){
            $query->where('IdCuentaAtencion', $NroCuenta);
        }

        if($NroDocumento = $request->NroDocumento){
            $query->whereHas('paciente', function($query) use($NroDocumento){
                return $query->where([
                    'IdDocIdentidad' => 1,
                    'NroDocumento' => $NroDocumento,
                ]);
            });
        }

        if($NroHistoriaClinica = $request->NroHistoriaClinica){
            $query->whereHas('paciente', function($query) use($NroHistoriaClinica){
                return $query->where([
                    'NroHistoriaClinica' => $NroHistoriaClinica,
                ]);
            });
        }

        if($ApellidosNombres = $request->ApellidosNombres){
            $ApellidosNombres = str_replace(" ", "", $ApellidosNombres);
            $query->whereHas('paciente', function($query) use($ApellidosNombres){
                return $query->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$ApellidosNombres%'");
            });
        }

        $itemsPerPage = $request->itemsPerPage?? -1;

        $data = $query->orderBy('FechaIngreso', 'desc')
        ->orderBy('HoraIngreso', 'desc')
        ->paginate($itemsPerPage);

        return AtencionResource::collection($data);
    }

    public function show(Atencion $atencion)
    {
        $data = new AtencionFormResource($atencion);
        return $data;
    }

    public function showInConsulta(Atencion $atencion)
    {
        return new AtencionShowInConsultaResource($atencion);
    }

    public function showInAlta(Atencion $atencion)
    {
        $atencion->load([
            'paciente',
            'diagnosticosEgreso.diagnostico',
            'diagnosticosEgreso.subClasificacionDx',
            'diagnosticosEgreso.ordenDx',
        ]);
        return new AtencionAltaResource($atencion);
    }

    public function destroy($id)
    {
        dd('destroy', $id);
    }

    public function info(Atencion $atencion)
    {
        $atencion->load([
            'estancias.servicio',
            'estancias.medicoRecibe.empleado',
            'estancias.cama',
            'estancias.diagnostico',
        ]);
        return new AtencionInfoResource($atencion);
    }

    public function infoEstancias(Atencion $atencion)
    {
        $estancias = $atencion->estancias()
        ->with(['servicio', 'medicoOrdena.empleado'])
        ->orderBy('Secuencia', 'desc')->get();
        return EstanciasInfoResource::collection($estancias);
    }

    public function showEnReceta(Atencion $atencion)
    {
        $data = new AtencionEnRecetaResource($atencion);
        return $data;
    }

    // ANAMNESIS
    public function getAnamnesis($IdAtencion)
    {
        $atencionEmergencia = AtencionEmergencia::firstWhere('IdAtencion', $IdAtencion);
        return new AnamnesisResource($atencionEmergencia);
    }

    public function saveAnamnesis(Request $request, $IdAtencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencionEmergencia = AtencionEmergencia::firstWhere('IdAtencion', $IdAtencion);
            $atencionEmergencia->TE = $request->TE;
            $atencionEmergencia->Motivo = $request->Motivo;
            $atencionEmergencia->Relato = $request->Relato;
            $atencionEmergencia->Antecedentes = $request->Antecedentes;
            $atencionEmergencia->EFGeneral = $request->EFGeneral;
            $atencionEmergencia->EFRespiratorio = $request->EFRespiratorio;
            $atencionEmergencia->EFCardiovascular = $request->EFCardiovascular;
            $atencionEmergencia->EFAbdomen = $request->EFAbdomen;
            $atencionEmergencia->EFNeurologico = $request->EFNeurologico;
            $atencionEmergencia->EFGentouriano = $request->EFGentouriano;
            $atencionEmergencia->EFLocomotor = $request->EFLocomotor;
            $atencionEmergencia->Otros = $request->Otros;
            $atencionEmergencia->Evolucion = $request->Evolucion;
            $atencionEmergencia->save();
            DB::connection('sigh')->commit();
            return new AnamnesisResource($atencionEmergencia);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }


    public function saveAlta(AltaRequest $request, $IdAtencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion = AltaAdmin::save($IdAtencion);

            dd('ok!');

            DB::connection('sigh')->commit();
            // return new AnamnesisResource($atencionEmergencia);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function deleteAlta(Request $request, $IdAtencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            dd('revertir alta');
            DB::connection('sigh')->commit();
            // return new AnamnesisResource($atencionEmergencia);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getTriaje(Request $request, Atencion $atencion)
    {
        // dd($atencion->toArray());
        $triaje = $atencion->triajeIngreso?? new Triaje();
        return new TriajeShowResource($triaje);
    }

}
