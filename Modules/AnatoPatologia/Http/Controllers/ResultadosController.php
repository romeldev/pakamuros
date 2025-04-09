<?php

namespace Modules\AnatoPatologia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\AnatoPatologia\Http\Requests\InformesRequest;
use Modules\AnatoPatologia\Http\Requests\ResultadoRequest;
use Modules\AnatoPatologia\Http\Resources\InformesResource;
use Modules\AnatoPatologia\Models\DetalleCervicalCambiosCel;
use Modules\AnatoPatologia\Models\DetalleCervicalInforme;
use Modules\AnatoPatologia\Models\DetalleCervicalOrganismo;
use Modules\AnatoPatologia\Models\Informes;

class ResultadosController extends Controller
{
    public function index(Request $request)
    {
        $data = Informes::with([
                'solicitudes.solicitudAnato', // Cargar Solicitud y TipoSolicitud
                'informeCervico', // Cargar DetalleCervicalInforme si existe
                // 'informeCervico.diagnosticosInf',
            ])
            ->where('EstadoPro', 2)
            ->when($request->IdInforme, function ($query) use ($request) {
                return $query->where('IdInforme', $request->IdInforme); // Corregido
            })
            // ->when(!$request->IdSolicitud && $request->IdAtencion, function ($query) use ($request) {
            //     return $query->where('IdAtencion', $request->IdAtencion);
            // })
            ->when($request->IdAtencion, function ($query) use ($request) {
                // Filtra los informes que pertenecen a las solicitudes de la atención especificada
                return $query->whereHas('solicitudes', function ($subQuery) use ($request) {
                    $subQuery->where('IdAtencion', $request->IdAtencion);
                });
            })

            ->paginate($request->itemsPerPage ?? 10);

        return InformesResource::collection($data);
    }

    public function show(Informes $informe)
    {
        return new InformesResource($informe);
    }

    public function informe(Informes $informe, Request $request)
    {
        \Log::info('Datos de InformeMacro:', [
            'exists' => $informe->informeMacro()->exists(),
            'Descripcion' => optional($informe->informeMacro)->Descripcion
        ]);
        \Log::info('Datos de InformeMicro:', [
            'exists' => $informe->informeMicro()->exists(),
            'Descripcion' => optional($informe->informeMicro)->Descripcion
        ]);
        $DescripcionMacro = $this->formatTextForPDF(
            optional($informe->informeMacro)->Descripcion ?? ''
        );
        $DescripcionMicro = $this->formatTextForPDF(
            optional($informe->informeMicro)->Descripcion ?? ''
        );

        $view = view('anatopatologia::reports.resultados.informe', array_merge(compact('informe'), [
            'formattedMacro' => $DescripcionMacro, 'formattedMicro' => $DescripcionMicro]))->render();
        if($request->format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $informe->solicitudes->atencionAnato->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }
    protected function formatTextForPDF($text)
    {
        if (empty(trim($text ?? ''))) {
            return '<span style="color: #999;">No especificado</span>';
        }
    
        // Primero escapamos todo el HTML para seguridad
        $text = e($text);
        
        // Luego convertimos **texto** a <strong>texto</strong>
        $text = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $text);
        
        // Convertimos saltos de línea a <br>
        $text = nl2br($text);
        
        return $text;
    }

}
