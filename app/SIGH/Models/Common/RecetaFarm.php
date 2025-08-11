<?php

namespace App\SIGH\Models\Common;

use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Maestra\RecetaEstado;
use Modules\Farmacia\Models\RecetaEspecialCorrelativo;
use Modules\Reporte\Traits\ReporteRecetaIndicaciones;
use Modules\Reporte\Traits\ReporteRecetaMedicamentos;

class RecetaFarm extends Receta
{
    use ReporteRecetaMedicamentos, ReporteRecetaIndicaciones;

    public function getTituloAttribute()
    {
        return "RECETA N° {$this->idReceta}";
    }

    public function getEsRecetaEspecialAttribute()
    {
        return optional($this->TipoRecetaAtencion)->Codigo === 'E';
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

    public function datosAdicionales()
    {
        return $this->hasOne(RecetaDatosAdicionales::class, 'IdReceta', 'idReceta')->withDefault();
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

    /*public function saveData($request)
    {
        $data = collect($request->Detalles);

        if (!$this->idReceta) {

            $this->FechaReceta = now();
            $this->idEstado = Receta::ESTADO_REGISTRO; // Registrado
            $this->IdPuntoCarga = $request->IdPuntoCarga;
            $this->idCuentaAtencion = $request->IdCuenta;
            $this->idServicioReceta = $request->IdServicio;
            $this->idMedicoReceta = $request->IdMedico;
            $this->IdVisitaMedica = $request->IdVisitaMedica;
            $this->IdAtencion = $request->IdAtencion;
            $this->SecuenciaEstancia = $request->SecuenciaEstancia;
            $this->IdEvolucion = $request->IdEvolucion;
            $this->IdUsuarioCrea = userId();
            $diasVigencia = $this->Servicio->VigenciaReceta ?? 1;// parametro(356) ?? 0;
            $this->fechaVigencia = $this->FechaReceta->copy()->addDays($diasVigencia)->format('Y-m-d');
            
        } else {
            // $this->detalles()->delete();
        }
        $this->IdTipoRecetaAtencion = $request->IdTipoRecetaAtencion;
        $this->save();
        // $this->saveDetalles($request->Detalles);
       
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
                    'IdFrecuencia' => $this->IdTipoRecetaAtencion <> Receta::RECETA_RAPIDA ? $row['IdFrecuencia'] : 8,
                    'DosisUnitaria' => $tipoProducto == 0 ? $row['DosisUnitaria'] : null,
                    'UnidadMedida' => $tipoProducto == 0 ? $row['UnidadMedida'] : null,
                    'IdUnidadMedidaDosis' => ($tipoProducto == 0 && $this->IdTipoRecetaAtencion <> Receta::RECETA_RAPIDA) ? $row['IdUnidadMedidaDosis'] : null,
                    'DuracionTratamiento' => $tipoProducto == 0 ? $row['DuracionTratamiento'] : null,
                ]
            ];
        })->toArray();

        $x = $this->items()->sync($data);

        $this->saveReporteRecetaMedicamentos($request);

        return $this;
    }*/

    public function saveData($request){
        
        $result = collect([]);
        $detalles = collect($request->Detalles)->map(function ($item) {
            $producto = CatalogoBienInsumo::find($item['IdItem']);
            $item['EsControlado'] = $producto->EsControlado ?? false;
            return $item;
        });

        $controlados = $detalles->where('EsControlado', true)->values();
        $noControlados = $detalles->where('EsControlado', false)->values();

        if ($noControlados->isNotEmpty() || $this->EsRecetaEspecial) {
            $detalle = $this->EsRecetaEspecial ? $detalles : $noControlados;
            $this->fillReceta($request);
            $this->save();
            $detalles = $this->mapDetalles($detalle);
            $this->items()->sync($detalles);
            $result->push($this->load('TipoRecetaAtencion'));
            $this->saveReporteRecetaMedicamentos();
            
        }

        if(!$this->idReceta || ($this->idReceta && !$this->EsRecetaEspecial)){

            foreach ($controlados as $medicamento) {
                $generador = RecetaEspecialCorrelativo::correlativo();
                $newReceta = new RecetaFarm();
                $request->IdTipoRecetaAtencion = Receta::RECETA_ESPECIAL;
                $newReceta->fillReceta($request);
                $newReceta->RecetaEspecialCorrelativo = $generador->Serie.'-'.$generador->Correlativo;
                $newReceta->save();
                RecetaEspecialCorrelativo::first()->update(['Correlativo' => $generador->Correlativo ]);

                $detalle = $newReceta->mapDetalles(collect([$medicamento]));
                $newReceta->items()->sync($detalle);
                $result->push($newReceta);
                $newReceta->saveReporteRecetaMedicamentos();
            }
        }

        return $result;

    }

    public function fillReceta($request)
    {   
        if (!$this->idReceta) {

            $this->FechaReceta = now();
            $this->idEstado = Receta::ESTADO_REGISTRO;
            $this->IdPuntoCarga = $request->IdPuntoCarga;
            $this->idCuentaAtencion = $request->IdCuenta;
            $this->idServicioReceta = $request->IdServicio;
            $this->idMedicoReceta = $request->IdMedico;
            $this->IdVisitaMedica = $request->IdVisitaMedica;
            $this->IdAtencion = $request->IdAtencion;
            $this->SecuenciaEstancia = $request->SecuenciaEstancia;
            $this->IdEvolucion = $request->IdEvolucion;
            $this->IdUsuarioCrea = userId();
            $this->IdTipoRecetaAtencion = $request->IdTipoRecetaAtencion ?? Receta::RECETA_UNICA_ESTANDARIZADA;

            $diasVigencia = $this->EsRecetaEspecial ? 3 : $this->Servicio->VigenciaReceta ?? 1;
            $this->fechaVigencia = $this->FechaReceta->copy()->addDays($diasVigencia)->format('Y-m-d');
        }
    }

    public function mapDetalles($data)
    {
        return $data->mapWithKeys(function ($row) {
            $tipoProducto = $row['TipoProducto'];
            return [
                $row['IdItem'] => [
                    'CantidadPedida' => $row['Cantidad'],
                    'Precio' => $row['Precio'],
                    'Total' => $row['Precio'] * $row['Cantidad'],
                    'SaldoEnRegistroReceta' => $row['Hay'],
                    'idDosisRecetada' => $row['IdDosis'],
                    'idEstadoDetalle' => $row['IdEstadoDetalle'],
                    'IdViaAdministracion' => $row['IdVia'],
                    'idDiagnostico' => $row['IdDiagnostico'],
                    'observaciones' => $row['Observaciones'],
                    'IdFrecuencia' => $this->IdTipoRecetaAtencion != Receta::RECETA_RAPIDA ? $row['IdFrecuencia'] : 8,
                    'DosisUnitaria' => $tipoProducto == 0 ? $row['DosisUnitaria'] : null,
                    'UnidadMedida' => $tipoProducto == 0 ? $row['UnidadMedida'] : null,
                    'IdUnidadMedidaDosis' => ($tipoProducto == 0 && $this->IdTipoRecetaAtencion != Receta::RECETA_RAPIDA) ? $row['IdUnidadMedidaDosis'] : null,
                    'DuracionTratamiento' => $tipoProducto == 0 ? $row['DuracionTratamiento'] : null,
                ]
            ];
        })->toArray();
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
        $this->deleteReporteRecetaMedicamentos();
        $this->detalles()->delete();
        return $this->delete();
    }

    public function anularData()
    {
        $this->idEstado = RecetaEstado::ANULADO;
        $this->save();
        return $this;
    }

    public function saveDespacho($detalles, $docDespacho)
    {
        $farmDetalles = $this->detalles;
        $many = [];
        foreach ($detalles as $detalle) {
            $farmDetalle = $farmDetalles->where('idItem', $detalle['IdProducto'])->first();
            if ($farmDetalle) {
                $data = [
                    'idEstadoDetalle' => 1,
                    'CantidadDespachada' => $detalle['Cantidad']
                ];
                if ($this->IdTipoRecetaAtencion == Receta::RECETA_DOSIS_UNITARIA) {
                    $data['CantidadPedida'] = $detalle['Cantidad'];
                }
                RecetaDetalle::where('idReceta', $farmDetalle->idReceta)
                    ->where('idItem', $farmDetalle->idItem)
                    ->update($data);
                    /*->update([
                        'idEstadoDetalle' => 1,
                        'CantidadDespachada' => $detalle['Cantidad'],
                    ]);*/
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
        $data = ['CantidadDespachada' => 0];
        if ($receta->IdTipoRecetaAtencion == Receta::RECETA_DOSIS_UNITARIA) {
            $data['CantidadPedida'] = 0;
        }
        $receta->detalles()->update($data);
        //$receta->detalles()->update(['CantidadDespachada' => 0]);
        return $receta;
    }

    public function saveDatosAdicionales($request){
        if ($this->EsRecetaEspecial) {
            $recibe = $request->Recibe;
            $this->DatosAdicionales->IdTipoDocumento = $recibe['IdTipoDocumento'];
            $this->DatosAdicionales->NroDocumento = $recibe['NroDocumento'];
            $this->DatosAdicionales->ApellidosNombre = $recibe['ApellidosNombre'];
            $this->DatosAdicionales->Direccion = $recibe['Direccion'];
            $this->DatosAdicionales->save();
        }
    }
}
