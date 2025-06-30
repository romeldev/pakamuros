<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Carbon\Carbon;
use App\Exports\ExportExcel;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Maestra\TipoServicio;
use App\SIGH\Models\Maestra\EstadoAtencion;
use Modules\CentroQuirurgico\Models\Programacion;
use Modules\CentroQuirurgico\Models\SOPSolicitud;
use Modules\CentroQuirurgico\Http\Requests\ProgramacionRequest;
use Modules\CentroQuirurgico\Http\Resources\AtencionPCQXResource;
use Modules\CentroQuirurgico\Http\Resources\ProgramacionResource;
use Modules\CentroQuirurgico\Http\Resources\ProgramacionShowResource;
use Modules\CentroQuirurgico\Http\Requests\ProgramacionBuscarCuentasRequest;
use Modules\CentroQuirurgico\Http\Resources\ProgramacionBuscarCuentasResource;
use Modules\CentroQuirurgico\Http\Requests\ProgramacionBuscarSolicitudesSopRequest;
use Modules\CentroQuirurgico\Http\Resources\ProgramacionBuscarSolicitudSopResource;



class ProgramacionController extends Controller
{

    public function queryData($request)
    {
        $query = Programacion::query()
            ->with([
                'Atencion.Paciente',
                'Sala',
                'Especialidad',
                'TipoAnestesia',
                'Cirujanos',
                'Anestesiologos',
                'ProgramacionDiagnosticos.Diagnostico',
                'ProgramacionProcedimientos.Procedimiento',
                'SolicitudSop',
                'SolicitudSop.Comorbilidades',
            ])
            ->when(($request->FechaInicio /*&& $request->FechaInicio!='null'*/), function ($q) use ($request) {
                $q->whereHas('SolicitudSop', function ($q) {
                    $q->whereDate('fecha_estimada_qx', '>=', request()->FechaInicio);
                });
                //return $q->whereDate('FechaProg', '>=', $request->FechaInicio);
            })
            ->when(($request->FechaFin /*&& $request->FechaFin!='null'*/), function ($q) use ($request) {
                $q->whereHas('SolicitudSop', function ($q) {
                    $q->whereDate('fecha_estimada_qx', '<=', request()->FechaFin);
                });
                //return $q->whereDate('FechaProg', '<=', $request->FechaFin);
            })
            ->when(($request->IdSala && $request->IdSala != 'null'), function ($q) use ($request) {
                return $q->where('IdSala', $request->IdSala);
            })
            ->when($request->BuscarPor == 'NroCuenta' && ($request->BuscarTexto && $request->BuscarTexto != 'null'), function ($q) use ($request) {
                $q->whereHas('Atencion', function ($q) use ($request) {
                    $q->where('IdCuentaAtencion', $request->BuscarTexto);
                });
            })
            ->when($request->BuscarPor == 'NumeroArchivo' && ($request->BuscarTexto && $request->BuscarTexto != 'null'), function ($q) use ($request) {
                $q->whereHas('Atencion.Paciente', function ($q) use ($request) {
                    $q->where('NroHistoriaClinica', $request->BuscarTexto);
                });
            })
            ->when($request->BuscarPor == 'NumeroHistoria' && ($request->BuscarTexto && $request->BuscarTexto != 'null'), function ($q) use ($request) {
                $q->whereHas('Atencion.Paciente', function ($q) use ($request) {
                    $q->where('NroDocumento', $request->BuscarTexto);
                });
            })
            ->when($request->BuscarPor == 'ApellidosNombres' && ($request->BuscarTexto && $request->BuscarTexto != 'null'), function ($q) use ($request) {
                $q->whereHas('Atencion.Paciente', function ($q) use ($request) {
                    $search = str_replace(" ", "", $request->BuscarTexto);
                    $q->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$search%'");
                });
            })
            ->orderBy('FechaProg', 'desc')
            ->orderBy('IdSala')
            ->orderBy('Orden');
        return $query;
    }

    public function index(Request $request)
    {
        $data = $this->queryData($request)
            ->paginate($request->itemsPerPage ?? 10);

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


            $IdSolicitudSop = $programacion->IdSolicitudSop;

            $deleted = $programacion->deleteData();

            if ($deleted) {

                DB::table('cqx_solicitud_sala_operaciones')
                    ->where('id', $IdSolicitudSop)
                    ->update(['EstadoProgramacion' => 0]);
            }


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

            ->when($request->BuscarPor == 'NroCuenta' && $request->BuscarTexto, function ($q) {
                $q->where('IdCuentaAtencion', request()->BuscarTexto);
            })
            ->when($request->BuscarPor == 'NumeroHistoria' && $request->BuscarTexto, function ($q) {
                $q->whereHas('Paciente', function ($q) {
                    $q->where('NroDocumento', request()->BuscarTexto);
                });
            })
            ->when($request->BuscarPor == 'NumeroArchivo' && $request->BuscarTexto, function ($q) {
                $q->whereHas('Paciente', function ($q) {
                    $q->where('NroHistoriaClinica', request()->BuscarTexto);
                });
            })
            ->when($request->BuscarPor == 'ApellidosNombres' && $request->BuscarTexto, function ($q) {
                $q->whereHas('Paciente', function ($q) {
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
            ->paginate($request->itemsPerPage ?? 10);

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
                return $q->whereHas('AtencionMaster', function ($q) use ($value) {
                    $q->where('IdTipoServicio', $value);
                });
            })
            ->when($request->IdServicio, function ($q, $value) {
                return $q->whereHas('AtencionMaster', function ($q) use ($value) {
                    $q->where('IdServicioIngreso', $value);
                });
            })
            ->when($request->BuscarPor == 'NroCuenta' && $request->BuscarTexto, function ($q) {
                $q->whereHas('AtencionMaster', function ($q) {
                    $q->where('IdCuentaAtencion', request()->BuscarTexto);
                });
            })
            ->when($request->BuscarPor == 'NumeroHistoria' && $request->BuscarTexto, function ($q) {
                $q->whereHas('AtencionMaster.Paciente', function ($q) {
                    $q->where('NroDocumento', request()->BuscarTexto);
                });
            })
            ->when($request->BuscarPor == 'NumeroArchivo' && $request->BuscarTexto, function ($q) {
                $q->whereHas('AtencionMaster.Paciente', function ($q) {
                    $q->where('NroHistoriaClinica', request()->BuscarTexto);
                });
            })
            ->when($request->BuscarPor == 'ApellidosNombres' && $request->BuscarTexto, function ($q) {
                $q->whereHas('AtencionMaster.Paciente', function ($q) {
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
            ->paginate($request->itemsPerPage ?? 10);

        return ProgramacionBuscarSolicitudSopResource::collection($data);
    }

    public function generarReporte(Request $request)
    {
        $programaciones = $this->queryData($request)
            ->get();

        $view = view('centroquirurgico::excel.programaciones-cqx', compact('programaciones'));
        if ($request->format == 'html') {
            return $view;
        }


        return (new ExportExcel($view))->download('PROG CENTRO QUIRÚRGICO.xlsx');
    }

    // public function buscarCuentaHospitalizacion($idAtencion)
    // {
    //     // Buscar atención base
    //     $atencionConsulta = Atencion::where('IdAtencion', $idAtencion)->first();
    //     if (!$atencionConsulta) {
    //         return response()->json(['error' => 'Atención no encontrada'], 404);
    //     }
    //     if ($atencionConsulta->IdTipoServicio ===3) {
    //         return response()->json([
    //             'IdAtencionFinal' => $atencionConsulta->IdAtencion,
    //             'LlegoAlServicio' => null,
    //         ]);
    //     }
    //     // Buscar la hospitalización más reciente del paciente
    //     $hospitalizacion = Atencion::where('IdPaciente', $atencionConsulta->IdPaciente)
    //         ->where('IdTipoServicio', 3)
    //         ->orderBy('FechaIngreso', 'desc')
    //         ->first();
    //     if (!$hospitalizacion) {
    //         return response()->json([
    //             'IdAtencionFinal' => $atencionConsulta->IdAtencion,
    //             'LlegoAlServicio' => null,
    //         ]);
    //     }
    //     // Usar la relación estanciaFinal para obtener solo la última
    //     $estanciaFinal = $hospitalizacion->estanciaFinal;
    //     return response()->json([
    //         'IdAtencionFinal' => $hospitalizacion->IdAtencion,
    //         'LlegoAlServicio' => $estanciaFinal ? (bool) $estanciaFinal->LlegoAlServicio : false,
    //     ]);
    // }
    public function buscarCuentaHospitalizacion($idAtencion)
    {
        // Buscar atención base       
        $atencionConsulta = $this->obtenerAtencion($idAtencion);
        if (!$atencionConsulta) {
            return response()->json(['error' => 'Atención no encontrada'], 404);
        }
        if ($atencionConsulta->IdTipoServicio === 3) {
            return response()->json([
                'IdAtencion' => $atencionConsulta->IdAtencion,
                'IdAtencionConvertido' => null,
                'LlegoAlServicio' => $atencionConsulta->estanciaFinal->LlegoAlServicio,
            ]);
        }
        $hospitalizacion = DB::connection('sigh')->select("
            SELECT 
                a1.IdTipoServicio as tipo_servicio,
                a1.IdAtencion AS id_consulta,
                a1.IdPaciente,
                a1.FechaIngreso AS fecha_consulta,
                a2.IdAtencion AS id_hospitalizacion,
                a2.FechaIngreso AS fecha_hospitalizacion,
                a2.IdTipoServicio AS TIPO_SERVICIO_HOSPI
            FROM 
                atenciones a1
            LEFT JOIN 
                atenciones a2 
                ON a1.IdPaciente = a2.IdPaciente 
                AND a2.IdTipoServicio = 3
            WHERE 
                a1.IdTipoServicio IN (1,2) 
                AND a1.IdAtencion = ?
            ORDER BY 
                a2.IdAtencion DESC
        ", [$idAtencion]);

        $id_hospitalizacion = ($hospitalizacion) ? $hospitalizacion[0]->id_hospitalizacion : null;

        if (!$id_hospitalizacion) {
            return response()->json(['error' => 'Esta atención no cuenta con hospitalizaciones'], 404);
        }
        $atencionConsultaHospitalizacion = $this->obtenerAtencion($id_hospitalizacion);
        $valores = [
            'IdAtencion' => $idAtencion,
            'IdAtencionConvertido' => $hospitalizacion[0]->id_hospitalizacion,
            'LlegoAlServicio' => $atencionConsultaHospitalizacion->estanciaFinal->LlegoAlServicio,
        ];
        //dd( $valores);
        return response()->json([
            'IdAtencion' => $idAtencion,
            'IdAtencionConvertido' => $hospitalizacion[0]->id_hospitalizacion,
            'LlegoAlServicio' => $atencionConsultaHospitalizacion->estanciaFinal->LlegoAlServicio,
        ]);
    }

    public function obtenerAtencion($idAtencion)
    {

        $atencionConsulta = Atencion::with('estanciaFinal')->where('IdAtencion', $idAtencion)->first();

        if (!$atencionConsulta) {
            return response()->json(['error' => 'Atención no encontrada'], 404);
        }

        return $atencionConsulta;
    }
}
