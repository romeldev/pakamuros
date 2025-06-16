<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use App\Models\Auditoria;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\SIGH\Models\Common\Atencion;
use Modules\CentroQuirurgico\Models\Complicacion;
use Modules\CentroQuirurgico\Models\SOPSolicitud;
use Modules\CentroQuirurgico\Models\IntervencionSSOP;
use Modules\CentroQuirurgico\Models\ConsecuenciaNotratamiento;
use Modules\CentroQuirurgico\Http\Requests\SolicSalaOpeRequest;
use Modules\CentroQuirurgico\Http\Resources\SOPSolicitudListResource;
use Modules\CentroQuirurgico\Http\Resources\SOPSolicitudShowResource;
use Illuminate\Support\Facades\DB;


class SOPSolicitudController extends Controller
{
    public function index(Request $request)
    {
        $records = $this->getData($request);
        return SOPSolicitudListResource::collection($records->paginate($request->per_page ?? 15));
    }

    public function show($id)
    {
        $solic = SOPSolicitud::with([
            'paciente.TipoDocIdentidad',
            'servicio',
            'especialista',
            'diagnosticos',
            'comorbilidades',
            'intervencionesPivot.producto',
            'intervencionesPivot.diagnostico',
            'atencion.fuenteFinanciamiento_sgh',
            'respuestaChecklist'
        ])->findOrFail($id);
        return response()->json(new SOPSolicitudShowResource($solic));
    }

    private function getData($request)
    {
        $query = SOPSolicitud::with([
            'paciente.TipoDocIdentidad',
            'servicio',
            'especialista',
            'atencion',
            'firma',
        ]);
        if (isset($request->emergencia) && $request->emergencia !== '') {
            $emergencia = $request->emergencia;
            if ($emergencia == 'EMERGENCIA') {
                $query->where('es_emergencia', 1);
            } elseif ($emergencia == 'ELECTIVA') {
                $query->where('es_emergencia', 0);
            } elseif ($emergencia == 'CIRUGIA DIA/PROC') {
                $query->whereNull('es_emergencia');
            }
        }
        isset($request->user_id) && $query->where('especialista_id', $request->user_id);
        isset($request->srv_origen_id) && $query->where('servicio_id', $request->srv_origen_id);
        //isset($request->emergencia) && $query->where('emergencia', $request->tipo);
        isset($request->paciente_id) && $query->where('paciente_id', $request->paciente_id);
        isset($request->fechaInicio) && $query->whereDate('fecha_estimada_qx', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('fecha_estimada_qx', '<=', $request->fechaFin);
        $query->when($request->BuscarPor == 'NroCuenta' && !empty($request->BuscarTexto), function ($query) {
            $query->whereHas('atencion', function ($query) {
                $query->where('IdCuentaAtencion', request()->BuscarTexto);
            });
        });
        $query->when($request->BuscarPor == 'NumeroHistoria' && !empty($request->BuscarTexto), function ($query) {
            $query->whereHas('paciente', function ($query) {
                $query->where('NroDocumento', request()->BuscarTexto);
            });
        });

        $query->when($request->BuscarPor == 'NumeroArchivo' && !empty($request->BuscarTexto), function ($query) {
            $query->whereHas('paciente', function ($query) {
                $query->where('NroHistoriaClinica', request()->BuscarTexto);
            });
        });
        $query->when($request->BuscarPor == 'ApellidosNombres' && !empty($request->BuscarTexto), function ($query) {
            $query->whereHas('paciente', function ($query) {
                $name = str_replace(' ', '', trim(request()->BuscarTexto));
                $query->whereRaw("RTRIM(CONCAT(ApellidoPaterno, ApellidoMaterno, PrimerNombre, SegundoNombre)) like '%$name%'");
            });
        });
        //orderby
        ($request->OrderBy == 'FechaEstimadaQxAsc') && $query->orderBy('fecha_estimada_qx', 'ASC');
        ($request->OrderBy == 'FechaEstimadaQxDesc') && $query->orderBy('fecha_estimada_qx', 'DESC');
        ($request->OrderBy == 'FechaCreacionAsc') && $query->orderBy('created_at', 'ASC');
        ($request->OrderBy == 'FechaCreacionDesc') && $query->orderBy('created_at', 'DESC');

        return $query;
    }

    //store
    public function store(SolicSalaOpeRequest $request)
    {
        $record = (new SOPSolicitud())->saveData($request->all());
        return response()->json(SOPSolicitudShowResource::make($record));
    }
    //store
    public function update(SOPSolicitud $solicitud, SolicSalaOpeRequest $request)
    {
        $record = $solicitud->saveData($request->all());
        return response()->json(SOPSolicitudShowResource::make($record));
    }

    public function print(SOPSolicitud $solicitud, Request $request) // deprecated
    {
        $raw = $solicitud;
        $solicitud = (new SOPSolicitudShowResource($solicitud))->resolve();
        // $diagnosticos = $solicitud['Diagnosticos'];
        $pdf_config = ["margin_top" => 25, "margin_bottom" => 15];
        if (isset($request->tipo) && $request->tipo == 'consentimiento') {
            $pdf = mpdfclass($pdf_config);
            $pdf->loadHeaderView('pdf.common.header_landscape');
            $html = view('centroquirurgico::pdf.salaOperacion.consentimiento', compact('solicitud', 'raw'));
            $pdf->loadHTML($html);
            return $pdf->stream();
        } else {
            $pdf_config['format'] = 'A5';
            $pdf_config['orientation'] = 'L';
            $pdf = mpdfclass($pdf_config);
            $pdf->loadHeaderView('pdf.common.header_landscape');

            $html = view('centroquirurgico::pdf.salaOperacion.solicitud', compact('solicitud'));
            $pdf->loadHTML($html);
            $pdf->loadHTML('<pagebreak>');
            $pdf->loadHTML($html);
            // $pdf->addView('centroquirurgico::pdf.salaOperacion.solicitud', compact('solicitud'));
            return $pdf->stream();
        }
    }

    public function destroy(SOPSolicitud $solicitud)
    {
        $atencion_id = $solicitud->atencion_id;
        $solicitud->diagnosticos()->detach();
        $solicitud->comorbilidades()->detach();
        $solicitud->complicacionesMany()->detach();
        $solicitud->consecuenciasNotratamiento()->detach();
        $solicitud->asistentes()->detach();
        $solicitud->tratamientos_alt()->detach();
        $solicitud->intervencionesPivot()->delete();
        $solicitud->delete();
        auditStore($solicitud, 'Eliminar', $solicitud->id, "IdAtencion:$atencion_id");
        return response()->json("Ok");
    }

    public function complicacionStore(Request $request)
    {
        //validate request
        $request->validate([
            'tipo_complicacion_id' => 'required|integer',
            'descripcion' => 'required|string|unique:cqx_complicaciones,descripcion',
        ]);
        $complicacion = Complicacion::create($request->all());
         $complicacion->load('tipoComplicacion');
        return response()->json($complicacion);
    }

    public function consecuenciaNotratamStore(Request $request)
    {
        //validate request
        $request->validate([
            'descripcion' => 'required|string|unique:cqx_consecuencias_notratamiento,descripcion',
        ]);
        $complicacion = ConsecuenciaNotratamiento::create($request->all());
        return response()->json($complicacion);
    }
    public function updateStatus(Request $request, $id)
    {
        // Validar la entrada: asegurarse de que el EstadoProgramacion es un valor válido
        $request->validate([
            'EstadoProgramacion' => 'required|integer|in:1,0,-1',  // 1, 0 o -1
        ]);

        try {
            // Buscar la solicitud por su ID
            $solicitud = SOPSolicitud::findOrFail($id);

            // Verificar que el estado de la programación sea diferente al actual antes de actualizar
            if ($solicitud->EstadoProgramacion == $request->EstadoProgramacion) {
                return response()->json([
                    'message' => 'El estado ya está en el valor solicitado',
                    'solicitud' => $solicitud
                ], 200);
            }

            // Actualizar el estado de la programación
            $solicitud->EstadoProgramacion = $request->EstadoProgramacion;
            $solicitud->save();  // Guardar el cambio en la base de datos

            return response()->json([
                'message' => 'Estado actualizado correctamente',
                'solicitud' => $solicitud
            ], 200);
        } catch (\Exception $e) {
            // En caso de error, manejar la excepción y devolver un mensaje de error
            return response()->json([
                'message' => 'Error al actualizar el estado',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function agregarMotivo(Request $request, $id)
    {
        // Validar la entrada: asegurarse de que el MotivoDenegado no esté vacío
        $request->validate([
            'MotivoDenegado' => 'required|string|max:255', // Puedes ajustar la longitud según tu requerimiento
        ]);

        try {
            // Buscar la solicitud por su ID
            $solicitud = SOPSolicitud::findOrFail($id);

            // Actualizar el motivo de denegación
            $solicitud->MotivoDenegado = $request->MotivoDenegado;
            $solicitud->EstadoProgramacion = '-1';
            $solicitud->save();  // Guardar el cambio en la base de datos

            return response()->json([
                'message' => 'Motivo de denegación agregado correctamente',
                'solicitud' => $solicitud
            ], 200);
        } catch (\Exception $e) {
            // En caso de error, manejar la excepción y devolver un mensaje de error
            return response()->json([
                'message' => 'Error al agregar el motivo',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function tipo(Request $request)
    {
        $query = SOPSolicitud::query();
        if (isset($request->emergencia) && $request->emergencia !== '') {
            $emergencia = $request->emergencia;

            if ($emergencia == 'EMERGENCIA') {
                $query->where('es_emergencia', 1);
            } elseif ($emergencia == 'ELECTIVA') {
                $query->where('es_emergencia', 0);
            } elseif ($emergencia == 'CIRUGIA DIA/PROC') {
                $query->whereNull('es_emergencia');
            }
        }

        $resultados = $query->get();

        $items = $resultados->map(function ($item) {
            return [
                'id' => $item->id, // ID de la solicitud
                'tipoSolicitud' => $item->es_emergencia === null
                    ? 'CIRUGIA DIA/PROC'
                    : ($item->es_emergencia ? 'EMERGENCIA' : 'ELECTIVA')
            ];
        });

        return response()->json(['items' => $items]);
    }
}
