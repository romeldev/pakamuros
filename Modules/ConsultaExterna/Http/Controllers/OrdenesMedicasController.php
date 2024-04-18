<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\Exports\CommonExport;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\EstadoAtencion;
use App\SIGH\Models\Maestra\TipoServicio;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ConsultaExterna\Http\Resources\OrdenMedicaResource;
use Modules\ConsultaExterna\Models\AtencionOrdenMedicaCE;

class OrdenesMedicasController extends Controller
{
    public function filter(Request $request)
    {
        $data = [];
        $data['especialistas'] = User::IsMedico()->DisplaySelect();
        return response()->json($data);
    }

    public function records(Request $request)
    {
        $data = Atencion::where('IdTipoServicio', TipoServicio::CONSULTA_EXTERNA)
            ->where('IdEstadoAtencion', '<>', EstadoAtencion::ANULADO)

            ->when($request->SoloConOrdenes, function ($q) {

                $q->where(function($q) {
                    $q->whereHas('SolicitudesEspecialidades', function ($q) {
                        $q->where('IdEstado', 1);
                    })
                    ->orWhereHas('AtencionInterconsultas', function ($q) {
                        $q->where('Estado', 1);
                    })
                    ->orWhereHas('Recetas', function ($q) {
                        $q->where('idEstado', '<>', 0);
                    });
                });
            })

            ->when($request->DesdeFecha, function ($q, $value) {
                $q->whereDate('FechaIngreso', '>=', $value);
            })
            ->when($request->HastaFecha, function ($q, $value) {
                $q->whereDate('FechaIngreso', '<=', $value);
            })

            ->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function($q) use($request) {
                $q->where('IdCuentaAtencion', $request->BuscarTexto);
            })

            ->when($request->BuscarPor=='NroHistoria' && $request->BuscarTexto, function($q) use($request) {
                $q->whereHas('Paciente', function($q) use($request){
                    $q->where('NroDocumento', $request->BuscarTexto);
                });
            })

            ->when($request->BuscarPor=='NroArchivo' && $request->BuscarTexto, function($q) use($request) {
                $q->whereHas('Paciente', function($q) use($request){
                    $q->where('NroHistoriaClinica', $request->BuscarTexto);
                });
            })

            ->when($request->BuscarPor=='ApellidosNombres' && $request->BuscarTexto, function($q) use($request) {
                $q->whereHas('Paciente', function($q) use($request){
                    $value = str_replace(" ", "", $request->BuscarTexto);
                    return $q->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$value%'");
                });
            })

            ->when($request->IdMedico, function ($q, $value) {
                $q->where('IdMedicoIngreso', $value);
            })

            ->with([
                'Paciente',
                'MedicoIngreso.Empleado',
                'ServicioIngreso',
                'SolicitudesEspecialidades' => function ($query) {
                    $query->where('IdEstado', 1)->with(['Especialidad', 'Diagnostico']);
                },
                'AtencionInterconsultas' => function ($query) {
                    $query->where('Estado', 1)->with([
                        'EspecialidadSolicitada',
                        'MotivoInterconsulta',
                        'InterconsultaDiagnosticos.Diagnostico'
                    ]);
                },
                'Recetas' => function ($query) {
                    $query->where('idEstado', '!=', 0)->with(['PuntoCarga', 'Detalles']);
                },
                'DestinoAtencion',
                'AtencionCe'
            ])
            ->OrderByDesc($request->OrdenarPor ?? 'IdAtencion')
            ->paginate();

        // return $data;

        return OrdenMedicaResource::collection($data);
    }

    public function records0(Request $request)
    {
        $raw = $this->getRecords($request);
        return OrdenMedicaResource::collection($raw->paginate());
    }

    public function download(String $type, Request $request)
    {

        $resources = [];
        $resources['records'] = OrdenMedicaResource::collection($this->getRecords($request)->get())->resolve();
        //convert Interconsultas array in string
        foreach ($resources['records'] as $key => $value) {
            $resources['records'][$key]['Interconsultas'] = implode(', ', $value['Interconsultas']);
        }
        auditStore('OrdenesMedicas', 'EXPORTAR', 0, 'EXPORTAR EXCEL ORDENES MEDICAS');


        return (new CommonExport())->resources($resources)->download('Ordenes medicas.xlsx');
    }

    private function getRecords($request)
    {
        $periodo = perdiodohelper($request->all())->getPeriod('Y-m-d');
        $date_ini = $periodo->start;
        $date_end = $periodo->end;
        $query = AtencionOrdenMedicaCE::query()
            ->with([
                'Paciente',
                'MedicoIngreso.Empleado',
                'ServicioIngreso',
                'SolicitudesEspecialidades' => function ($query) {
                    $query->where('IdEstado', 1)->with(['Especialidad', 'Diagnostico']);
                },
                'AtencionInterconsultas' => function ($query) {
                    $query->where('Estado', 1)->with([
                        'EspecialidadSolicitada',
                        'MotivoInterconsulta',
                        'InterconsultaDiagnosticos.Diagnostico'
                    ]);
                },
                'Recetas' => function ($query) {
                    $query->where('idEstado', '!=', 0)->with(['PuntoCarga', 'Detalles']);
                },
                'DestinoAtencion',
                'AtencionCe'
            ])
            ->whereDate('FechaIngreso', '>=', $date_ini)
            ->whereDate('FechaIngreso', '<=', $date_end)
            ->OrderByDesc('IdAtencion');
        isset($request->user_medico_id) && $query->whereHas('medicoIngreso', function ($query) use ($request) {
            $query->where('IdEmpleado', $request->user_medico_id);
        });

        isset($request->hc) && $query->whereHas('paciente', function ($query) use ($request) {
            $query->where('NroHistoriaClinica', $request->hc);
        });

        return $query;
    }
}
