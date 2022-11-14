<?php

namespace App\SIGH\SIGHNegocios;

use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHCommon\Parametro;
use App\SIGH\SIGHCommon\Receta;
use App\SIGH\SIGHCommon\RecetaDetalle;
use App\SIGH\SIGHMaster\CatalogoServicioHosp;

class RecetaAdmin extends Receta {

    public function saveData($IdPuntoCarga, $FechaReceta, $IdCuenta, $IdServicio, $IdMedico, $detalles=[])
    {
        $isNew = !$this->idReceta;
        $detalles = collect($detalles);


        $diasVigencia = parametro(356)?? 0;
        $fechaVigencia = $FechaReceta->addDays($diasVigencia);
        // dd($FechaReceta, $fechaVigencia);

        $this->IdPuntoCarga = $IdPuntoCarga;
        $this->FechaReceta = $FechaReceta;
        $this->idCuentaAtencion = $IdCuenta;
        $this->idServicioReceta = $IdServicio;
        $this->idMedicoReceta = $IdMedico;
        $this->idEstado = 1; // Registrado
        $this->fechaVigencia = Parametro::find(356);
        $this->save();

        $atencion = Atencion::firstWhere('IdCuentaAtencion', $IdCuenta);

        $IdTipoFinanciamiento = $atencion->IdFormaPago;

        $serviciosHos = CatalogoServicioHosp::query()
            ->where('IdTipoFinanciamiento', $IdTipoFinanciamiento)
            ->whereIn('IdProducto', $detalles->pluck('IdItem')->toArray())
            ->get();

        if(!$isNew){ //solo en modificar
            $x = $this->detalles()->delete();
        }

        $detalles = $detalles->map(function($row) use ($serviciosHos){
            // consulta financiamiento del catalogo
            // $catFin = $serviciosHos->firstWhere('IdProducto', $row['IdItem']);
            // $row['Precio'] = $catFin->PrecioUnitario;

            $saldoActual = $row['SaldoActual'] ?? 0;
            $precio = $row['Precio'] ?? 0;

            $body = [
                'idItem' => $row['IdProducto'],
                'CantidadPedida' => $row['Cantidad'],
                'Precio' => $precio,
                'Total' => $precio * $row['Cantidad'],
                'SaldoEnRegistroReceta' => $saldoActual,
                'SaldoEnDespachoReceta' => null,
                'CantidadDespachada' => null,
                'idDosisRecetada' => $row['IdDosis']?? null,
                'idEstadoDetalle' => 1, // Recetado
                'MotivoAnulacionMedico' => null,
                'observaciones' => $row['Observaciones']?? null,
                'IdViaAdministracion' => $row['IdVia']?? null,
                'idDiagnostico' => $row['IdDiagnostico'],
            ];
            return new RecetaDetalle($body);
        });


        $this->detalles()->saveMany($detalles);
        $this->load('detalles');
        // dd('receta', $this->toArray());
        return $this;
    }

    public function removeData()
    {
        $this->detalles()->delete();
        return $this->delete();
    }
}
