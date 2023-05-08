<?php

namespace App\SIGH\Models\Common;

use App\SIGH\Models\Facturacion\CatalogoBienInsumo;

class RecetaFarm extends Receta {

    protected static function booted()
    {
        static::addGlobalScope('RecetasProc', function ($query) {
            $query->where('IdPuntoCarga', 5);
        });
    }

    public function detalles()
    {
        return $this->hasMany(RecetaDetalleFarm::class, 'idReceta', 'idReceta');
    }

    public function items()
    {
        // return $this->hasManyThrough(
        //     CatalogoBienInsumo::class,
        //     RecetaDetalleFarm::class,
        //     'idReceta', // Foreign key on RecetaDetalleFarm table...
        //     'IdProducto', // Foreign key on CatalogoBienInsumo table...
        //     'idReceta', // Local key on RecetaFarm table...
        //     'idItem' // Local key on RecetaDetalleFarm table...
        // )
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
        // ;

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

    public function saveData($request)
    {
        if(!$this->idReceta){
            $diasVigencia = parametro(356)?? 0;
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
            $this->save();
        }else{
            // $this->detalles()->delete();
        }
        // $this->saveDetalles($request->Detalles);


        $data = collect($request->Detalles);

        $data = $data->mapWithKeys(function($row){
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
                    'IdFrecuencia' => $row['IdFrecuencia'],
                    'observaciones' => $row['Observaciones'],
                ]
            ];
        })->toArray();

        $x = $this->items()->sync($data);
        // dd($x, $this->items->toArray());
        // dd('RecetaFarm', $this->toArray());
        return $this;
    }

    public function saveDetalles($detalles)
    {
        $detalles = collect($detalles);
        $detalles = $detalles->map(function($row){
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
        $this->detalles()->delete();
        return $this->delete();
    }
}
