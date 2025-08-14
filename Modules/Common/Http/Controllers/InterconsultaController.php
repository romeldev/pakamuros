<?php

namespace Modules\Common\Http\Controllers;

use App\Services\TicketGenerator;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\ConsultaExterna\ProgramacionMedica;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Common\Http\Requests\InterconsultaRequest;
use Modules\Common\Http\Resources\InterconsultaResource;
use Modules\Common\Models\Interconsulta;
use Modules\Common\Http\Requests\InterconsultaRespuestaRequest;
use Modules\Common\Http\Resources\InterconsultaEspecialistaResource;
use Modules\Common\Http\Resources\InterconsultaInfoResource;
use Modules\Common\Http\Resources\InterEspecialidadProgramadResource;
use Modules\Common\Http\Resources\InterconsultaShowResource;
use Modules\Common\Http\Resources\InterconsultaSolicitudResource;
use Modules\Common\Http\Resources\InterconsultaSolicitudResponse;

class InterconsultaController extends Controller
{


    public function showInfo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = Interconsulta::where('IdAtencion', $request->IdAtencion)
        ->with([
            'Servicio',
            'EspecialidadSolicitante',
            'MedicoSolicitante.empleado',
            'EspecialidadSolicitada',
            'MedicoSolicitado.empleado',
            'MotivoInterconsulta',
            'TipoInterconsulta',
            'InterconsultaDiagnosticos.Diagnostico',
            'InterconsultaDiagnosticos.SubclasificacionDx',
        ])
        ->first();

        return new InterconsultaResource($data);
    }

    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = Interconsulta::where('IdAtencion', $request->IdAtencion)
        ->with([
            'Servicio',
            'EspecialidadSolicitante',
            'MedicoSolicitante.empleado',
            'EspecialidadSolicitada',
            'MedicoSolicitado.empleado',
            'MotivoInterconsulta',
            'TipoInterconsulta',
            'InterconsultaDiagnosticos.Diagnostico',
            'InterconsultaDiagnosticos.SubclasificacionDx',
        ])
        ->get();

        return InterconsultaResource::collection($data);
    }

    public function store(InterconsultaRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $interconsulta = (new Interconsulta())->saveData($request);
            // return new InterconsultaShowResource($interconsulta);
            DB::connection()->commit();
            return new InterconsultaShowResource($interconsulta);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Interconsulta $interconsulta)
    {
        $interconsulta->load(['triajeDiagnosticos.diagnostico']);
        return new InterconsultaResource($interconsulta);
    }

    public function info(Interconsulta $interconsulta)
    {
        $interconsulta->load([
            'Servicio',
            'EspecialidadSolicitante',
            'MedicoSolicitante.empleado',
            'EspecialidadSolicitada',
            'MedicoSolicitado.empleado',
            'MotivoInterconsulta',
            'TipoInterconsulta',
            'InterconsultaDiagnosticos.Diagnostico',
            'InterconsultaDiagnosticos.SubclasificacionDx',
            'Atencion',
            'Paciente',
            'Evolucion',
        ])
        ->first();

        return new InterconsultaInfoResource($interconsulta);
    }

    public function update(InterconsultaRequest $request, Interconsulta $interconsulta)
    {
        DB::connection()->beginTransaction();
        try {
            $interconsulta->saveData($request);
            // return new InterconsultaShowResource($interconsulta);
            DB::connection()->commit();
            return new InterconsultaShowResource($interconsulta);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(Interconsulta $interconsulta)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $interconsulta->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function solicitudes(Request $request)
    {
        $data = Interconsulta::with([
            'Servicio',
            'MedicoSolicitante.Empleado',
            'EspecialidadSolicitada',
            'MedicoSolicitado.Empleado',
            'MotivoInterconsulta',
        ])
        ->whereHas('Atencion', function($query) use ($request) {
            $query->whereIn('IdTipoServicio', [TipoServicio::EMERGENCIA, TipoServicio::HOSPITALIZACION]);
        })
        ->when($request->IdEspecialidad, function ($query) use ($request) {
            return $query->where('IdEspecialidadSolicitada', $request->IdEspecialidad);
        })
        ->when($request->Fecha, function ($query) use ($request) {
            return $query->whereDate('FechaSolicitud', '<=', $request->Fecha);
        })
        ->orderBy('FechaSolicitud', 'desc')
        ->paginate($request->itemsPerPage?? 10);

        return InterconsultaSolicitudResource::collection($data);
    }

    public function saveRespuesta(InterconsultaRespuestaRequest $request, Interconsulta $interconsulta)
    {
        DB::connection()->beginTransaction();
        try {
            $interconsulta->saveRespuesta($request);
            // return new InterconsultaShowResource($interconsulta);
            DB::connection()->commit();
            return new InterconsultaShowResource($interconsulta);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function especialidadesProgramadas(Request $request)
    {
        $programaciones = ProgramacionMedica::with([
            'Medico.Empleado',
            'Especialidad',
        ])->whereDate('Fecha', $request->fecha)->get();

        $medicos = $programaciones->unique('Medico.IdMedico')->pluck('Medico')->sortBy('IdMedico')->values();

        $especialidades = $programaciones->unique('Especialidad.IdEspecialidad')->pluck('Especialidad')->sortBy('IdEspecialidad')->values();

        $interconsultas = Interconsulta::whereDate('FechaSolicitud', $request->fecha)->get();


        foreach($especialidades as $especialidad){
            $especialidad->interconsultas = $interconsultas->where('IdEspecialidadSolicitada', $especialidad->IdEspecialidad);
            // $medicos = $programaciones->where('IdEspecialidad', $especialidad->IdEspecialidad);
            // $especialidad->medicos = $medicos;
            // $especialidad->programaciones = $programaciones->where('IdEspecialidad', $especialidad->IdEspecialidad);
        }

        return InterEspecialidadProgramadResource::collection($especialidades);
    }

    public function ticket(Interconsulta $interconsulta)
    {   //dd($request->session_id);
        $usuarioImprime = getUserAuth()->ApellidosNombres ?? 'Desconocido';
        $view = view('common::reports.interconsulta.ticket', compact('interconsulta','usuarioImprime'))->render();
        // return $view;
        
        return TicketGenerator::make($view, 80, 100);
    }

    public function report(Request $request, Interconsulta $interconsulta)
    {
        $view = view('common::reports.interconsulta.report', compact('interconsulta'))->render();
        if($request->format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('header-html', view('reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function formato(Request $request, Interconsulta $interconsulta)
    {
        $view = view('common::reports.interconsulta.formato', compact('interconsulta'))->render();
        if($request->format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function buscarEspecialistas(Request $request) {
        $data = Medico::with('Empleado')
            ->whereHas('Especialidades', function ($query) use ($request) {
                $query->where('Especialidades.IdEspecialidad', $request->IdEspecialidad);
            })
            ->get();

        return InterconsultaEspecialistaResource::collection($data);
    }

    public function asignarEspecialista(Interconsulta $interconsulta, Request $request)
    {
        $interconsulta->IdMedicoSolicitado = $request->IdMedico;
        $interconsulta->save();
        return new InterconsultaSolicitudResource($interconsulta);
    }
}
