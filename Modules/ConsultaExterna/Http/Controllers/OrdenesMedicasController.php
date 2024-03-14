<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\Exports\CommonExport;
use App\SIGH\Models\Common\Atencion;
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
        $periodo = perdiodohelper($request->all())->getPeriod('Y-m-d');
        $desdeFecha = $periodo->start;
        $hastaFecha = $periodo->end;

        $data = Atencion::where('IdTipoServicio', 1)
            ->where(function ($q) {
                $q->whereHas('SolicitudesEspecialidades', function ($q) {
                    $q->where('IdEstado', 1);
                })
                    ->orWhereHas('AtencionInterconsultas', function ($q) {
                        $q->where('Estado', 1);
                    })
                    ->orWhereHas('Recetas', function ($q) {
                        $q->where('idEstado', '<>', 0);
                    });
            })

            ->when($request->user_medico_id, function ($value) use ($request) {
                $value->whereHas('MedicoIngreso', function ($value) use ($request) {
                    $value->where('IdEmpleado', $request->user_medico_id);
                });
            })
            ->when($request->hc, function ($value) {
                $value->whereHas('Paciente', function ($value) {
                    $value->where('NroHistoriaClinica', $value);
                });
            })

            ->whereDate('FechaIngreso', '>=', $desdeFecha)
            ->whereDate('FechaIngreso', '<=', $hastaFecha)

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
            ->OrderByDesc('IdAtencion')
            ->paginate();

        // return $data;

        return OrdenMedicaResource::collection($data);
    }

    public function recordsOld(Request $request)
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
