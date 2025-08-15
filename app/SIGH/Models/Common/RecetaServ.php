<?php

namespace App\SIGH\Models\Common;

use App\SIGH\Models\Facturacion\CatalogoBienInsumo;

class RecetaServ extends Receta {

    protected static function booted()
    {
        static::addGlobalScope('RecetasProc', function ($query) {
            $query->where('IdPuntoCarga', '<>', 5);
        });
    }

    public function detalles()
    {
        return $this->hasMany(RecetaDetalleServ::class, 'idReceta', 'idReceta');
    }

    public function items()
    {
        return $this->belongsToMany(CatalogoBienInsumo::class, 'RecetaDetalle', 'idReceta', 'idItem', 'idReceta', 'IdProducto');
    }


    //tiene muchos diagnosticos a travez del detalle y que sean unicos
    public function diagnosticos()
    {
        return $this->hasManyThrough(Diagnostico::class, RecetaDetalleServ::class, 'idReceta', 'idDiagnostico', 'idReceta', 'idDiagnostico')->distinct();
    }

    public function saveData($request)
    {
        $action = 'A';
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
            $this->IdOrdenProcedimiento = $request->IdOrdenProcedimiento; // modulo procedimientos
            $this->save();
        }else{
            $this->detalles()->delete();
            $action = 'M';
        }

        $this->saveDetalles($request->Detalles);
        auditSIGH($this, $action);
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
                'SaldoEnRegistroReceta' => 0,
                'SaldoEnDespachoReceta' => null,
                'CantidadDespachada' => null,
                'idDosisRecetada' => 0,
                'idEstadoDetalle' => RecetaDetalle::ESTADO_RECETADO,
                'MotivoAnulacionMedico' => null,
                'observaciones' => $row['Observaciones'],
                'IdViaAdministracion' => null,
                'idDiagnostico' => $row['IdDiagnostico'],
            ];
            return new RecetaDetalleServ($body);
        });
        return $this->detalles()->saveMany($detalles);
    }

    public function removeData()
    {
        $this->detalles()->delete();
        auditSIGH($this, "E");
        return $this->delete();
    }
}
