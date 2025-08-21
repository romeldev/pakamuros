<?php

namespace Modules\AnatoPatologia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\AnatoPatologia\Http\Resources\InformesResource;
use Modules\AnatoPatologia\Http\Resources\SolicitudesExcelExport;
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

    public function listInformes(Request $request)
    {
        $data = Informes::with([
                'solicitudes.atencionAnato',
                'solicitudes.atencionAnato.paciente', // Asumiendo que existe esta relación
                'usuarioFin.medico'
            ])
            ->where('EstadoPro', 2)
            ->when($request->BuscarPor == 'NroCuenta' && $request->BuscarTexto, function($q) use ($request) {
                $q->whereHas('solicitudes.atencionAnato', function($subQuery) use ($request) {
                    $subQuery->where('IdCuentaAtencion', 'like', '%' . $request->BuscarTexto . '%');
                });
            })
            ->when($request->BuscarPor == 'NroHistoria' && $request->BuscarTexto, function($q) use ($request) {
                $q->whereHas('solicitudes.atencionAnato.paciente', function($subQuery) use ($request) {
                    $subQuery->where('NroDocumento', 'like', '%' . $request->BuscarTexto . '%');
                });
            })
            ->when($request->BuscarPor == 'NroArchivo' && $request->BuscarTexto, function($q) use ($request) {
                $q->whereHas('solicitudes.atencionAnato.paciente', function($subQuery) use ($request) {
                    $subQuery->where('NroHistoriaClinica', 'like', '%' . $request->BuscarTexto . '%');
                });
            })
            ->when($request->BuscarPor == 'ApellidosNombres' && $request->BuscarTexto, function($q) use ($request) {
                $q->whereHas('solicitudes.atencionAnato.paciente', function($subQuery) use ($request) {
                    $value = str_replace(' ', '', $request->BuscarTexto);
                    $subQuery->whereRaw("REPLACE(CONCAT(ApellidoPaterno, ApellidoMaterno, PrimerNombre), ' ', '') LIKE ?", ["%{$value}%"]);
                });
            })
            ->when($request->IdTipoSolicitud, function($q) use ($request) {
                $q->whereHas('solicitudes', function($subQuery) use ($request) {
                    $subQuery->where('IdTipoSolicitud', $request->IdTipoSolicitud);
                });
            })
            ->when($request->IdServicio, function($q) use ($request) {
                $q->whereHas('solicitudes.atencionAnato', function($subQuery) use ($request) {
                    $subQuery->where('IdServicioIngreso', $request->IdServicio);
                });
            })
            ->when($request->IdMedico, function($q) use ($request) {
                $q->whereHas('usuarioFin.medico', function($subQuery) use ($request) {
                    $subQuery->where('IdMedico', $request->IdMedico);
                });
            })
            ->when($request->DesdeFecha, function ($q, $value) {
                $q->whereDate('FechaRecepcion', '>=', $value);
            })
            ->when($request->HastaFecha, function ($q, $value) {
                $q->whereDate('FechaRecepcion', '<=', $value);
            })
            ->orderBy('IdInforme', 'asc')
            ->paginate($request->itemsPerPage ?? 10);

        return InformesResource::collection($data);
    }

    
    public function excel(Request $request)
    {
        $archivoName = 'SOLICITUDES ANATOMÍA PATOLÓGICA.xlsx';
        
        // Llama a un método que devuelva la colección completa (sin paginación ni recursos)
        $fullData = $this->getInformesQuery($request)->get();
    
        // Filtrar campos
        $filteredData = $fullData->map(function ($item) {
            return [
                'IdInforme' => $item->IdInforme,
                'EsPositivo' => $item->EsPositivo,
                'FechaFinaliza' => optional($item->updated_at)->format('Y/m/d'),
                'Correlativo' => $item->solicitudes->Correlativo,
                'Paciente' => $item->solicitudes->atencionAnato->paciente->ApellidosNombres ?? null,
                'Edad' => $item->solicitudes->atencionAnato->paciente->EdadText ?? null,
                'Solicitud' => $this->getInitials($item->solicitudes->solicitudAnato->Descripcion ?? null),
                'Cantidad' => $item->solicitudes->Cantidad ?? null,
                'ServicioOrigen' => $item->solicitudes->atencionAnato->servicioIngreso->Nombre ?? null,
                'UsuarioFinaliza' => $item->usuarioFin->ApellidosNombres ?? null,
                'TipoPieza' => $item->solicitudes->IdTipoSolicitud == 1 
                            ? ($item->solicitudes->biopsiaPieza->Descripcion ?? null) 
                            : ($item->solicitudes->solicitudAnato->Descripcion ?? null),
                'CIE10' => isset($item->informeMicro)
                            ? $item->informeMicro->diagnosticosInf->pluck('Codigo')->implode(', ')
                            : null,
                
                'Diagnostico' => isset($item->informeMicro)
                            ? $item->informeMicro->diagnosticosInf->pluck('Descripcion')->implode(', ')
                            : null,
            ];
        });
    
        $view = view('anatopatologia::reports.resultados.reportExcel', ['data' => $filteredData]);
        return Excel::download(new SolicitudesExcelExport($view), $archivoName);
    }
    private function getInitials($description)
    {
        if (!$description) {
            return null;
        }

        // Dividir el string en palabras y obtener la primera letra de cada una
        $words = explode(' ', $description);
        $initials = '';

        foreach ($words as $word) {
            $initials .= strtoupper(substr($word, 0, 1)); // Toma la primera letra y lo convierte en mayúscula
        }

        return $initials;
    }
    public function getInformesQuery(Request $request)
    {
        return Informes::with([
                'solicitudes.atencionAnato',
                'solicitudes.atencionAnato.paciente',
                'usuarioFin.medico'
            ])
            ->where('EstadoPro', 2)
            ->when($request->BuscarPor == 'NroCuenta' && $request->BuscarTexto, function($q) use ($request) {
                $q->whereHas('solicitudes.atencionAnato', function($subQuery) use ($request) {
                    $subQuery->where('IdCuentaAtencion', 'like', '%' . $request->BuscarTexto . '%');
                });
            })
            ->when($request->BuscarPor == 'NroHistoria' && $request->BuscarTexto, function($q) use ($request) {
                $q->whereHas('solicitudes.atencionAnato.paciente', function($subQuery) use ($request) {
                    $subQuery->where('NroDocumento', 'like', '%' . $request->BuscarTexto . '%');
                });
            })
            ->when($request->BuscarPor == 'NroArchivo' && $request->BuscarTexto, function($q) use ($request) {
                $q->whereHas('solicitudes.atencionAnato.paciente', function($subQuery) use ($request) {
                    $subQuery->where('NroHistoriaClinica', 'like', '%' . $request->BuscarTexto . '%');
                });
            })
            ->when($request->BuscarPor == 'ApellidosNombres' && $request->BuscarTexto, function($q) use ($request) {
                $value = str_replace(' ', '', $request->BuscarTexto);
                $q->whereHas('solicitudes.atencionAnato.paciente', function($subQuery) use ($value) {
                    $subQuery->whereRaw("REPLACE(CONCAT(ApellidoPaterno, ApellidoMaterno, PrimerNombre), ' ', '') LIKE ?", ["%{$value}%"]);
                });
            })
            ->when($request->IdTipoSolicitud, function($q) use ($request) {
                $q->whereHas('solicitudes', function($subQuery) use ($request) {
                    $subQuery->where('IdTipoSolicitud', $request->IdTipoSolicitud);
                });
            })
            ->when($request->IdServicio, function($q) use ($request) {
                $q->whereHas('solicitudes.atencionAnato', function($subQuery) use ($request) {
                    $subQuery->where('IdServicioIngreso', $request->IdServicio);
                });
            })
            ->when($request->IdMedico, function($q) use ($request) {
                $q->whereHas('usuarioFin.medico', function($subQuery) use ($request) {
                    $subQuery->where('IdMedico', $request->IdMedico);
                });
            })
            ->when($request->DesdeFecha, function ($q, $value) {
                $q->whereDate('FechaRecepcion', '>=', $value);
            })
            ->when($request->HastaFecha, function ($q, $value) {
                $q->whereDate('FechaRecepcion', '<=', $value);
            })
            ->orderBy('updated_at', 'desc');
    }
    
}
