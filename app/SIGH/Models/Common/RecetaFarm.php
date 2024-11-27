<?php

namespace App\SIGH\Models\Common;

use App\Services\TicketGenerator;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Modules\Firma\Models\Doc;
use Modules\Reporte\Traits\ReporteRecetaMedicamentos;

class RecetaFarm extends Receta
{
    use ReporteRecetaMedicamentos;

    public function getTituloAttribute()
    {
        return "RECETA N° {$this->idReceta}";
    }

    protected static function booted()
    {
        static::addGlobalScope('RecetasProc', function ($query) {
            $query->where('IdPuntoCarga', 5);
        });
    }

    public function getVigenteAttribute()
    {
        return $this->fechaVigencia->format('Y-m-d') >= now()->format('Y-m-d');
    }

    public function detalles()
    {
        return $this->hasMany(RecetaDetalleFarm::class, 'idReceta', 'idReceta');
    }

    public function detallesItem()
    {
        return $this->hasMany(RecetaDetalleItem::class, 'idReceta', 'idReceta');
    }

    public function items()
    {
        return $this->belongsToMany(CatalogoBienInsumo::class, 'RecetaDetalle', 'idReceta', 'idItem', 'idReceta', 'IdProducto')
            // ->withPivot([
            //     'CantidadPedida',
            //     'Precio',
            //     'Total',
            //     'SaldoEnRegistroReceta',
            //     'idDosisRecetada',
            //     'idEstadoDetalle',
            //     'IdViaAdministracion',
            //     'idDiagnostico',
            //     'IdFrecuencia',
            //     'observaciones',
            // ])
        ;
    }

    

    public function generarPdf($output='inline', $format='pdf')
    {
        $receta = $this;

        $view = view('common::reports.receta.medicamentos', compact('receta'))->render();

        if($format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '5mm');
        $pdf->setOption('margin-left', '5mm');
        $pdf->setOption('margin-right', '5mm');
        $pdf->setOption('margin-bottom', '0');
        $pdf->loadHTML($view);

        if($output=='inline'){
            return $pdf->inline("RECETA-{$this->idReceta}.pdf");
        }

        if($output=='output') {
            return $pdf->output();
        }

        // $pdf = \SnappyPDF::loadHTML($view);

        // $pdf->setOptions([
        //     'margin-top' => 5,
        //     'margin-left' => 5,
        //     'margin-right' => 5,
        // ]);
        // return $pdf->inline();

    }

    public function saveData($request)
    {//dd($this->RecetaInterna); 
        if (!$this->idReceta) {
            $diasVigencia = parametro(356) ?? 0;
            $this->FechaReceta = now();
            $this->fechaVigencia = $this->FechaReceta->copy()->addDays($diasVigencia)->format('Y-m-d');
            $this->idEstado = Receta::ESTADO_REGISTRO; // Registrado
            $this->IdPuntoCarga = $request->IdPuntoCarga;
            $this->idCuentaAtencion = $request->IdCuenta;
            $this->idServicioReceta = $request->IdServicio;
            $this->idMedicoReceta = $request->IdMedico;
            $this->IdVisitaMedica = $request->IdVisitaMedica;
            $this->IdAtencion = $request->IdAtencion;
            $this->SecuenciaEstancia = $request->SecuenciaEstancia;
            $this->IdEvolucion = $request->IdEvolucion;
            $this->RecetaInterna = $request->RecetaInterna ?? false;
            
        } else {
            $this->RecetaInterna = $request->RecetaInterna ?? false;   
            // $this->detalles()->delete();
        }
        $this->save();
        // $this->saveDetalles($request->Detalles);

        
        $data = collect($request->Detalles);

        $data = $data->mapWithKeys(function ($row) use($request) {
            $tipoProducto = $row['TipoProducto'];

            return [
                $row['IdItem'] => [
                    'CantidadPedida' => $row['Cantidad'],
                    'Precio' => $row['Precio'],
                    'Total' => $row['Precio'] * $row['Cantidad'],
                    'SaldoEnRegistroReceta' => $row['Hay'],
                    // 'SaldoEnDespachoReceta' => null,
                    // 'CantidadDespachada' => null,
                    'idDosisRecetada' => $row['IdDosis'],
                    'idEstadoDetalle' => $row['IdEstadoDetalle'], //RecetaDetalle::ESTADO_RECETADO,
                    // 'MotivoAnulacionMedico' => null,
                    'IdViaAdministracion' => $row['IdVia'],
                    'idDiagnostico' => $row['IdDiagnostico'],
                    'observaciones' => $row['Observaciones'],

                    // new
                    'IdFrecuencia' => !$request->RecetaInterna ? $row['IdFrecuencia'] : 8,
                    'DosisUnitaria' => $tipoProducto == 0 ? $row['DosisUnitaria'] : null,
                    'UnidadMedida' => $tipoProducto == 0 ? $row['UnidadMedida'] : null,
                    'DuracionTratamiento' => $tipoProducto == 0 ? $row['DuracionTratamiento'] : null,
                ]
            ];
        })->toArray();
        //dd($data);
        $x = $this->items()->sync($data);
        // dd($x, $this->items->toArray());
        // dd('RecetaFarm', $this->toArray());


        $this->saveReporteRecetaFarmacia($request);

        return $this;
    }

    



    public function saveDetalles($detalles)
    {
        $detalles = collect($detalles);
        $detalles = $detalles->map(function ($row) {
            $body = [
                'idItem' => $row['IdItem'],
                'CantidadPedida' => $row['Cantidad'],
                'Precio' => $row['Precio'],
                'Total' => $row['Precio'] * $row['Cantidad'],
                'SaldoEnRegistroReceta' => $row['Hay'],
                'SaldoEnDespachoReceta' => null,
                'CantidadDespachada' => null,
                'idDosisRecetada' => $row['IdDosis'],
                'idEstadoDetalle' => RecetaDetalle::ESTADO_RECETADO,
                'MotivoAnulacionMedico' => null,
                'IdViaAdministracion' => $row['IdVia'],
                'idDiagnostico' => $row['IdDiagnostico'],

                'IdFrecuencia' => $row['IdFrecuencia'],
                'observaciones' => $row['Observaciones'],
            ];
            return new RecetaDetalleFarm($body);
        });
        return $this->detalles()->saveMany($detalles);
    }

    public function removeData()
    {
        $this->deleteReporteRecetaFarmacia();
        $this->detalles()->delete();
        return $this->delete();
    }

    public function saveDespacho($detalles, $docDespacho)
    {
        $farmDetalles = $this->detalles;
        $many = [];
        foreach ($detalles as $detalle) {
            $farmDetalle = $farmDetalles->where('idItem', $detalle['IdProducto'])->first();
            if ($farmDetalle) {
                RecetaDetalle::where('idReceta', $farmDetalle->idReceta)
                    ->where('idItem', $farmDetalle->idItem)
                    ->update([
                        'idEstadoDetalle' => 1,
                        'CantidadDespachada' => $detalle['Cantidad'],
                    ]);
                $many[] = new RecetaDetalleItem([
                    'idItem' => $detalle['IdProducto'],
                    'CantidadDespachada' => $detalle['Cantidad'],
                    'DocumentoDespacho' => $docDespacho,
                ]);
            }
        }
        $this->detallesItem()->delete();
        $this->detallesItem()->saveMany($many);
        return $this;
    }

    //ActualizaRecetaCabeceraYDetalle
    public static function revertirDespachoRecetaYDetalle($idReceta, $idComprobantePago = 0)
    {
        $receta = RecetaFarm::where('idReceta', $idReceta)->orWhere('idComprobantePago', $idComprobantePago)->first();
        $receta->idEstado = Receta::ESTADO_REGISTRO;
        $receta->save();
        $receta->detallesItem()->delete();
        $receta->detalles()->update(['CantidadDespachada' => 0]);
        return $receta;
    }


    // FIRMA DIGITAL

    public function reporteRecetaFarmacia()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'idReceta')
            ->where('TipoReporte', Doc::RECETA_FARMACIA)
            ->withDefault(['TipoReporte' => Doc::RECETA_FARMACIA]);
    }

    public function reporteRecetaIndicaciones()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'idReceta')
            ->where('TipoReporte', Doc::RECETA_INDICACIONES)
            ->withDefault(['TipoReporte' => Doc::RECETA_INDICACIONES]);
    }

    public function saveReporteRecetaFarmacia()
    {
        if($this->reporteRecetaFarmacia->exists()) {
            $this->reporteRecetaFarmacia->delete();
        }

        $this->reporteRecetaFarmacia->Original = base64_encode($this->generaReporteRecetaFarmacia('output'));
        $this->reporteRecetaFarmacia->save();
    }

    public function deleteReporteRecetaFarmacia()
    {
        if($this->reporteRecetaFarmacia->exists()) {
            $this->reporteRecetaFarmacia->delete();
        }
    }

    public function generaReporteRecetaFarmacia($output='inline')
    {
        $receta = $this;

        $receta->load([
            'Atencion.AtencionDiagnosticos.Diagnostico',
            'Atencion.AtencionDiagnosticos.SubClasificacionDx',
            'Detalles.Diagnostico',
            'Detalles.Item',
        ]);

        $view = view('common::reports.receta-unica.index', compact('receta'))->render();
        $header = view('common::reports.receta-unica.header', compact('receta'))->render();
        $footer = view('common::reports.receta-unica.footer', compact('receta'))->render();

        if(request()->format=='html') return $view;

        if(request()->format=='html-header') return $header;
        
        if(request()->format=='html-footer') return $footer;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '10mm');
        $pdf->setOption('margin-right', '10mm');
        $pdf->setOption('footer-line', false);
        $pdf->setOption('margin-bottom', '40mm');
        $pdf->setOption('header-html', $header);
        $pdf->setOption('footer-html', $footer);
        $pdf->loadHTML($view);


        if($output=='inline'){
            return $pdf->inline("RECETA-{$this->idReceta}.pdf");
        }

        if($output=='output') {
            return $pdf->output();
        }
    }

    public function generaReporteRecetaIndicaciones($output='inline')
    {
        $receta = $this;

        $receta  = $this;
        $receta->load([
            'Detalles.Item',
        ]);
        $view = view('common::reports.receta-unica.indicaciones', compact('receta'))->render();

        if(request()->format=='html'){
            return $view;
        }
        return TicketGenerator::make($view, 80, 90);

        if($output=='inline'){
            return $pdf->inline("RECETA-{$this->idReceta}.pdf");
        }

        if($output=='output') {
            return $pdf->output();
        }
    }
}
