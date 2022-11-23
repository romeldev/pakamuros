<?php

namespace App\SIGH\Negocios;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Common\RecetaDetalle;
use App\SIGH\Models\Facturacion\CatalogoServicioHosp;

class RecetaAdmin extends Receta {

    public function saveData($IdPuntoCarga, $FechaReceta, $IdCuenta, $IdServicio, $IdMedico, $detalles=[], $IdVisitaMedica=null)
    {
        $isNew = !$this->idReceta;
        $detalles = collect($detalles);


        $diasVigencia = parametro(356)?? 0;
        $fechaVigencia = $FechaReceta->copy()->addDays($diasVigencia);

        $this->IdPuntoCarga = $IdPuntoCarga;
        $this->FechaReceta = $FechaReceta;
        $this->idCuentaAtencion = $IdCuenta;
        $this->idServicioReceta = $IdServicio;
        $this->idMedicoReceta = $IdMedico;
        $this->idEstado = 1; // Registrado
        $this->fechaVigencia = $fechaVigencia;
        $this->IdVisitaMedica = $IdVisitaMedica;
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
        $this->load('detallesV');
        // dd('receta', $this->toArray());
        return $this;
    }

    public function removeData()
    {
        $this->detalles()->delete();
        return $this->delete();
    }
}
