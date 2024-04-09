<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\EstadoAtencion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\CentroQuirurgico\Http\Requests\ProgramacionBuscarCuentasRequest;
use Modules\CentroQuirurgico\Http\Requests\ProgramacionBuscarSolicitudesSopRequest;
use Modules\CentroQuirurgico\Http\Requests\ProgramacionRequest;
use Modules\CentroQuirurgico\Http\Resources\ProgramacionBuscarCuentasResource;
use Modules\CentroQuirurgico\Http\Resources\ProgramacionBuscarSolicitudSopResource;
use Modules\CentroQuirurgico\Http\Resources\ProgramacionResource;
use Modules\CentroQuirurgico\Http\Resources\ProgramacionShowResource;
use Modules\CentroQuirurgico\Models\Programacion;
use Modules\CentroQuirurgico\Models\SOPSolicitud;
use Modules\Maestro\Models\TipoServicio;

class ProgramacionController extends Controller
{
    public function index(Request $request)
    {
        $data = Programacion::query()
            ->with([
                'Atencion.Paciente',
                'Sala',
                'Especialidad',
                'TipoAnestesia',
                'Cirujanos',
                'Anestesiologos',
                'ProgramacionDiagnosticos.Diagnostico',
                'ProgramacionProcedimientos.Procedimiento',
            ])
            ->when($request->Fecha, function ($q, $value) {
                return $q->whereDate('FechaProg', '>=', $value)
                    ->whereDate('FechaProg', '<=', $value);
            })
            ->when($request->IdSala, function ($q, $value) {
                return $q->where('IdSala', $value);
            })
            ->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function ($q) {
                $q->whereHas('Atencion', function($q){
                    $q->where('IdCuentaAtencion', request()->BuscarTexto);
                });
            })
            ->when($request->BuscarPor=='NumeroArchivo' && $request->BuscarTexto, function ($q) {
                $q->whereHas('Atencion.Paciente', function($q){
                    $q->where('NroHistoriaClinica', request()->BuscarTexto);
                });
            })
            ->when($request->BuscarPor=='NumeroHistoria' && $request->BuscarTexto, function ($q) {
                $q->whereHas('Atencion.Paciente', function($q){
                    $q->where('NroDocumento', request()->BuscarTexto);
                });
            })
            ->when($request->BuscarPor=='ApellidosNombres' && $request->BuscarTexto, function ($q) {
                $q->whereHas('Atencion.Paciente', function($q){
                    $search = str_replace(" ", "", request()->BuscarTexto);
                    $q->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$search%'");
                });
            })
            ->orderBy('FechaProg', 'desc')
            ->orderBy('IdSala')
            ->orderBy('Orden')
            ->paginate($request->itemsPerPage?? 10);

        return ProgramacionResource::collection($data);
    }

    public function store(ProgramacionRequest $request)
    {
        DB::beginTransaction();
        try {
            $programacion = (new Programacion())->saveData($request);

            $programacion->load([
                'ProgramacionDiagnosticos.Diagnostico',
                'ProgramacionProcedimientos.Procedimiento',
                'programacionProfesionales.Profesional',
            ]);
            // dd($programacion->toArray());
            // return new ProgramacionResource($programacion);
            DB::commit();
            return new ProgramacionResource($programacion);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(ProgramacionRequest $request, Programacion $programacion)
    {
        DB::beginTransaction();
        try {
            $programacion->saveData($request);
            // return new ProgramacionResource($programacion);
            DB::commit();
            return new ProgramacionResource($programacion);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Programacion $programacion)
    {
        return new ProgramacionShowResource($programacion);
    }

    public function destroy(Programacion $programacion)
    {
        DB::beginTransaction();
        try {
            $deleted = $programacion->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }


    public function buscarCuentas(ProgramacionBuscarCuentasRequest $request)
    {
        $data = Atencion::where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->with(['ProgramacionCqx'])
            ->when($request->IdTipoServicio, function ($q, $value) {
                return $q->where('IdTipoServicio', $value);
            })
            ->when($request->IdServicio, function ($q, $value) {
                return $q->where('IdServicioIngreso', $value);
            })

            ->when($request->Fecha, function ($q, $value) {
                return $q->whereDate('FechaIngreso', '>=', $value)
                    ->whereDate('FechaIngreso', '<=', $value);
            })

            ->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function ($q) {
                $q->where('IdCuentaAtencion', request()->BuscarTexto);
            })
            ->when($request->BuscarPor=='NumeroHistoria' && $request->BuscarTexto, function ($q) {
                $q->whereHas('Paciente', function($q){
                    $q->where('NroDocumento', request()->BuscarTexto);
                });
            })
            ->when($request->BuscarPor=='NumeroArchivo' && $request->BuscarTexto, function ($q) {
                $q->whereHas('Paciente', function($q){
                    $q->where('NroHistoriaClinica', request()->BuscarTexto);
                });
            })
            ->when($request->BuscarPor=='ApellidosNombres' && $request->BuscarTexto, function ($q) {
                $q->whereHas('Paciente', function($q){
                    $search = str_replace(" ", "", request()->BuscarTexto);
                    $q->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$search%'");
                });
            })

            ->orderBy('FechaIngreso', 'desc')
            ->orderBy('HoraIngreso', 'asc')
            ->with([
                'Paciente.Sexo',
                'ServicioIngreso',
                'MedicoIngreso',
            ])
            ->paginate($request->itemsPerPage?? 10);

        return ProgramacionBuscarCuentasResource::collection($data);
    }

    public function buscarSolicitudesSop(ProgramacionBuscarSolicitudesSopRequest $request)
    {
        $data = SOPSolicitud::query()
            ->with(['Programacion'])
            ->when($request->Fecha, function ($query, $value) {
                return $query->whereDate('fecha_estimada_qx', '>=', $value)
                    ->whereDate('fecha_estimada_qx', '<=', $value);
            })
            ->when($request->IdTipoServicio, function ($q, $value) {
                return $q->whereHas('AtencionMaster', function($q) use ($value){
                    $q->where('IdTipoServicio', $value);
                });
            })
            ->when($request->IdServicio, function ($q, $value) {
                return $q->whereHas('AtencionMaster', function($q) use ($value){
                    $q->where('IdServicioIngreso', $value);
                });
            })
            ->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function ($q) {
                $q->whereHas('AtencionMaster', function($q){
                    $q->where('IdCuentaAtencion', request()->BuscarTexto);
                });
            })
            ->when($request->BuscarPor=='NumeroHistoria' && $request->BuscarTexto, function ($q) {
                $q->whereHas('AtencionMaster.Paciente', function($q){
                    $q->where('NroDocumento', request()->BuscarTexto);
                });
            })
            ->when($request->BuscarPor=='NumeroArchivo' && $request->BuscarTexto, function ($q) {
                $q->whereHas('AtencionMaster.Paciente', function($q){
                    $q->where('NroHistoriaClinica', request()->BuscarTexto);
                });
            })
            ->when($request->BuscarPor=='ApellidosNombres' && $request->BuscarTexto, function ($q) {
                $q->whereHas('AtencionMaster.Paciente', function($q){
                    $search = str_replace(" ", "", request()->BuscarTexto);
                    $q->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$search%'");
                });
            })
            ->orderBy('fecha_estimada_qx', 'desc')
            ->with([
                'Especialista',
                'Servicio',
                'AtencionMaster.Paciente.Sexo',
                'AtencionMaster.ServicioIngreso',
                'AtencionMaster.MedicoIngreso.Empleado',
                'Diagnosticos',
                'IntervencionesPivot.Producto',
            ])
            ->paginate($request->itemsPerPage?? 10);

        return ProgramacionBuscarSolicitudSopResource::collection($data);
    }
}
