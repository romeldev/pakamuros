<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Laboratorio\Models\v1\Orden;
use Modules\CentroQuirurgico\Models\Checklist;
use Modules\CentroQuirurgico\Models\ItemChecklist;
use Modules\CentroQuirurgico\Models\RespuestaChecklist;
use Modules\CentroQuirurgico\Http\Resources\LaboratorioResource;
use Modules\CentroQuirurgico\Http\Resources\RespuestaChecklistResource;

class RespuestaChecklistController extends Controller
{
public function index(Request $request)
{
        dd($request->all()); // 👈 Esto te mostrará todos los datos recibidos en la petición

    $data = RespuestaChecklist::with(['orden.examenes.pruebas'])
        ->when($request->IdAtencion, function ($query, $IdAtencion) {
            return $query->whereHas('orden', function ($q) use ($IdAtencion) {
                $q->where('id_atencin', $IdAtencion); // 👈 usa el nombre real del campo
            });
        })
        ->paginate($request->itemsPerPage ?? 10);

    return LaboratorioResource::collection($data);
}



    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $record = (new RespuestaChecklist())->saveData($request->all());
            DB::commit();
            return response()->json(['message' => 'Registro creado con éxito'], 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public function show(RespuestaChecklist $seguimiento)
    {
        return response()->json(RespuestaChecklistResource::make($seguimiento));
    }

    public function update(Request $request)
    {
        try {
            DB::beginTransaction();
            $RespuestaChecklist = RespuestaChecklist::where('IdSolicitud', $request->IdSolicitudSop)->first();
            $RespuestaChecklist->Respuesta =  $request->resultados;
            $RespuestaChecklist->save();
            // $record = $seguimiento->saveData($request->all());
            DB::commit();
            return response()->json(['message' => 'Registro actualizado con éxito'], 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public function destroy(RespuestaChecklist $seguimiento)
    {
        try {
            DB::beginTransaction();
            DB::commit();
            return response()->json(['message' => 'Registro eliminado con éxito'], 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }
    public function reporte(Request $request, RespuestaChecklist $reporteRespuesta)
    {
        $tipo = 'historias-clinicas';
        $checklist = Checklist::with(['item.seccion', 'item.subitems'])
            ->where('Tipo', $tipo)
            ->firstOrFail();
        // Cargar relación anidada: respuestChecklist -> atencion -> paciente
        $reporteRespuesta->load('respuestChecklist.atencion.pacienteCompleto');
        // Obtener la atención desde la relación
        $atencion = optional(optional($reporteRespuesta->respuestChecklist)->atencion);
        $respuestas = $reporteRespuesta->Respuesta ?? [];
        $itemsSinSeccion = [];
        $itemsConSeccion = [];
        foreach ($checklist->item as $item) {
            $itemData = [
                'IdItem' => $item->IdItem,
                'Nombre' => $item->Nombre,
                'IdSeccion' => $item->IdSeccion,
                'NombreSeccion' => $item->seccion->Nombre ?? 'Sección ' . $item->IdSeccion,
                'Respuesta' => '',
                'Observacion' => '',
                'Subitems' => [],
            ];
            foreach ($item->subitems as $sub) {
                $itemData['Subitems'][] = [
                    'IdSubitems' => $sub->IdSubitems,
                    'Nombre' => $sub->Nombre,
                    'Respuesta' => '',
                    'Observacion' => '',
                ];
            }
            // Respuesta al ítem principal
            foreach ($respuestas as $res) {
                if (isset($res['IdItem']) && $res['IdItem'] == $item->IdItem) {
                    $itemData['Respuesta'] = $res['Respuesta'] ?? '';
                    $itemData['Observacion'] = $res['Observacion'] ?? '';
                }
            }
            // Respuesta a subitems
            foreach ($itemData['Subitems'] as &$subitem) {
                foreach ($respuestas as $res) {
                    if (isset($res['IdSubitem']) && $res['IdSubitem'] == $subitem['IdSubitems']) {
                        $subitem['Respuesta'] = $res['Respuesta'] ?? '';
                        $subitem['Observacion'] = $res['Observacion'] ?? '';
                    }
                }
            }
            if (is_null($item->IdSeccion)) {
                $itemsSinSeccion[] = $itemData;
            } else {
                $itemsConSeccion[$item->IdSeccion]['seccion'] = $itemData['NombreSeccion'];
                $itemsConSeccion[$item->IdSeccion]['items'][] = $itemData;
            }
        }

        // Renderizado
        $view = view('centroquirurgico::reports.checklist', compact('itemsSinSeccion', 'itemsConSeccion', 'atencion'))->render();

        if ($request->format == 'html') {
            return $view;
        }

        // PDF
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        //  $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);

        return $pdf->inline();
    }
}
