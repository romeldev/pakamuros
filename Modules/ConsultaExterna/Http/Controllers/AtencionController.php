<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ConsultaExterna\Http\Requests\EgresoRequest;
use Modules\ConsultaExterna\Http\Resources\AnamnesisResource;
use Modules\ConsultaExterna\Http\Resources\AntecedentesResource;
use Modules\ConsultaExterna\Http\Resources\AtencionConsultaResource;
use Modules\ConsultaExterna\Http\Resources\AtencionShowResource;
use Modules\ConsultaExterna\Http\Resources\AtencionResource;
use Modules\ConsultaExterna\Http\Resources\ConsultaResource;
use Modules\ConsultaExterna\Http\Resources\EgresoResource;
use Modules\ConsultaExterna\Http\Resources\ExamenFisicoResource;

class AtencionController extends Controller
{
    public function index(Request $request)
    {
        $query = Atencion::with([
            'FuenteFinanciamiento',
            'ServicioIngreso',
            'Paciente.TipoNumeracion',
            'Estancias.Servicio',
            'Cuenta.Estado',
            'Cuenta.UsuarioCrea',
            'Estado',
        ])
        ->where('IdTipoServicio', [TipoServicio::CONSULTA_EXTERNA])
        ->where('EsPacienteExterno', '<>', 1);

        $query->when($request->Fecha, function($query) use($request){
            return $query->whereDate('FechaIngreso', $request->Fecha);
        });

        $query->when($request->IdServicio, function($query) use($request){
            return $query->where('IdServicioIngreso', $request->IdServicio);
        });

        $query->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function($query) use($request){
            return $query->where('IdCuentaAtencion', $request->BuscarTexto);
        });

        $query->when($request->BuscarPor=='NroDocumento' && $request->BuscarTexto, function($query) use($request){
            return $query->whereHas('Paciente', function($query) use($request){
                return $query->where('NroDocumento', $request->BuscarTexto);
            });
        });

        $query->when($request->BuscarPor=='NroHistoriaClinica' && $request->BuscarTexto, function($query) use($request){
            return $query->whereHas('Paciente', function($query) use($request){
                return $query->where('NroHistoriaClinica', $request->BuscarTexto);
            });
        });

        $query->when($request->BuscarPor=='ApellidosNombres' && $request->BuscarTexto, function($query) use($request){
            return $query->whereHas('Paciente', function($query) use($request){
                $ApellidosNombres = str_replace(" ", "", $request->BuscarTexto);
                return $query->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$ApellidosNombres%'");
            });
        });

        $data = $query->orderBy('FechaIngreso', 'desc')
        ->orderBy('HoraIngreso', 'desc')
        ->paginate($request->itemsPerPage?? 10);

        return AtencionResource::collection($data);
    }

    public function show(Atencion $atencion)
    {
        $atencion->load([
            'Estancias',
            'Estancias.Servicio',
            'Estancias.Diagnostico',
            'Estancias.MedicoRecibe.Empleado',
            'Estancias.MedicoEnvia.Empleado',
            'Estancias.Cama',
            'Estancias.Cama.ServicioPropietario',
            'Estancias.Cama.ServicioUbicacionActual',
            'Estancias.Cama.TipoCama',
            'Estancias.Cama.EstadoCama',

            'AtencionDiagnosticos',
            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx',
            'AtencionDiagnosticos.OrdenDx',

            'RecetasFarm',
            'RecetasFarm.Estado',
            'RecetasFarm.PuntoCarga',
            'RecetasFarm.Detalles.Item',

            'RecetasServ',
            'RecetasServ.Estado',
            'RecetasServ.PuntoCarga',
            'RecetasServ.Detalles.Item',

            'SolicitudesProcedimientos.Producto',
            'SolicitudesProcedimientos.Diagnostico',

            'AtencionInterconsultas.EspecialidadSolicitada',
            'AtencionInterconsultas.MotivoInterconsulta',
            'AtencionInterconsultas.InterconsultaDiagnosticos.Diagnostico',

            'OrdenesTerapias.Terapia',
            'OrdenesTerapias.Procedimientos',

            'Procedimientos.Producto',
            'Procedimientos.Diagnostico',
        ]);

        return new AtencionShowResource($atencion);
    }

    public function saveConsultaOld(Request $request, Atencion $atencion)
    {
        $atencion->load([
            'Diagnosticos.Diagnostico',
            'Diagnosticos.SubClasificacionDx'
        ]);

        $CitaDiagMed = $atencion->diagnosticos->map(function($item) {
            return '('.$item->Diagnostico->Codigo.'-'.$item->SubClasificacionDx->Codigo.' -'.$item->Diagnostico->Descripcion.')';
        })->implode("\n");


        $atencion->Paciente->DatosAdicionales->update([
            'antecedQuirurgico' => $request->AntecedentesQuirurgicos,
            'antecedPatologico' => $request->AntecedentesPatologicos,
            'antecedObstetrico' => $request->AntecedentesObstetricos,
            'antecedAlergico' => $request->AntecedentesAlergias,
            'antecedFamiliar' => $request->AntecedentesFamiliares,
            'antecedentes' => $request->AntecedentesOtros,
        ]);
        // dd('Paciente->DatosAdicionales', $atencion->Paciente->DatosAdicionales->toArray());

        $cita = $atencion->Cita;

        $atencion->AtencionCe->update([
            'NroHistoriaClinica' => $atencion->Paciente->NroHistoriaClinica,
            'CitaDniMedicoJamo' => NULL,
            'CitaFecha' => $cita->Fecha->format('Y-m-d').' '. $cita->HoraInicio,
            'CitaMedico' => $cita->Medico->Empleado->ApellidosNombres,
            'CitaServicioJamo' => $cita->Servicio->Nombre,
            'CitaIdServicio' => $cita->IdServicio,
            'CitaMotivo' => $request->MotivoConsulta,
            'CitaExamenClinico' => $request->ExamenClinico,
            'CitaDiagMed' => $CitaDiagMed,
            'CitaExClinicos' => NULL,
            'CitaTratamiento' => NULL,
            'CitaObservaciones' => NULL,
            'CitaFechaAtencion' => now(),
            'CitaIdUsuario' => auth()->id(),
        ]);

        // dd('atencion->AtencionCe', $atencion->AtencionCe->toArray());
        return new AtencionConsultaResource($atencion);
        // $atencionCe = [
        //     'idAtencion' => 458497,
        //     'NroHistoriaClinica' => 23183,
        //     'CitaDniMedicoJamo' => NULL,
        //     'CitaFecha' => '2023-04-14 18:00:00',
        //     'CitaMedico' => 'Lopez CORREA MARIO STIVEN',
        //     'CitaServicioJamo' => 'TERAPIA FISICA 3',
        //     'CitaIdServicio' => 252,
        //     'CitaMotivo' => 'motivo..',
        //     'CitaExamenClinico' => 'clinico...',
        //     'CitaDiagMed' => '(K29.0-P -Gastritis aguda hemorragica)',
        //     'CitaExClinicos' => NULL,
        //     'CitaTratamiento' => NULL,
        //     'CitaObservaciones' => NULL,
        //     'CitaFechaAtencion' => '2023-04-14 16:13:00',
        //     'CitaIdUsuario' => 479,
        // ];
    }

    public function getConsulta(Atencion $atencion)
    {
        return new AtencionConsultaResource($atencion);
    }


    public function hojaAtencion(Atencion $atencion)
    {
        $view = view('consultaexterna::reports.atencion.hoja_atencion', compact('atencion'))->render();
        // return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('header-html', view('common::reports.partials.header')->render());
        $pdf->loadHTML(utf8_decode($view));
        return $pdf->inline();
    }

    public function saveEgreso(EgresoRequest $request, Atencion $atencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion->saveEgreso($request);
            // return new EgresoResource($atencion);
            DB::connection('sigh')->commit();
            return new EgresoResource($atencion);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function saveConsulta(Request $request, Atencion $atencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion->saveConsulta($request);
            // return new ConsultaResource($atencion);
            DB::connection('sigh')->commit();
            return new ConsultaResource($atencion);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function saveAntecedentes(Request $request, Atencion $atencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion->saveAntecedentes($request);
            // return new AntecedentesResource($atencion);
            DB::connection('sigh')->commit();
            return new AntecedentesResource($atencion);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function saveExamenFisico(Request $request, Atencion $atencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion->saveExamenFisico($request);
            // return new ExamenFisicoResource($atencion);
            DB::connection('sigh')->commit();
            return new ExamenFisicoResource($atencion);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function saveAnamnesis(Request $request, Atencion $atencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion->saveAnamnesis($request);
            // return new AnamnesisResource($atencion);
            DB::connection('sigh')->commit();
            return new AnamnesisResource($atencion);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
