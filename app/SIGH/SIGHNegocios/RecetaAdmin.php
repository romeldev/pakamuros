<?php

namespace App\SIGH\SIGHNegocios;

use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHCommon\Receta;
use App\SIGH\SIGHCommon\RecetaDetalle;
use App\SIGH\SIGHMaster\CatalogoServicioHosp;

class RecetaAdmin extends Receta {


    public static function saveRecetas($IdCuenta, $IdServicio, $IdMedico, $FechaReceta=null)
    {
        $FechaReceta = $FechaReceta?? now()->format('d-m-Y H:i');
        $request = request();

        $recetas = [];

        $recetaKeys = [ 'farmacia', 'anatomia', 'banco', 'ecografiaG', 'ecografiaO', 'farmacia', 'otrosCpt', 'patologia', 'rayos', 'tomografia' ]; // sin farmacia

        foreach($recetaKeys as $recetaKey)
        {
            if($request["$recetaKey.IdReceta"] || isset($request["$recetaKey.detalles"][0]) ){
                $detalles = $request["$recetaKey.detalles"];
                $IdReceta = $request["$recetaKey.IdReceta"];
                $IdPuntoCarga = $request["$recetaKey.IdPuntoCarga"];
    
                $recetas[]= (new RecetaAdmin)->saveReceta(
                    $IdReceta,
                    $IdPuntoCarga,
                    $FechaReceta,
                    $IdCuenta,
                    $IdServicio,
                    $IdMedico,
                    $detalles
                );
            }
        }

        return [
            'IdCuenta' => $IdCuenta,
            'IdServicio' => $IdServicio,
            'IdMedico' => $IdMedico,
            'FechaReceta' => $FechaReceta,
            'recetas' => $recetas
        ];
    }

    public function saveReceta($IdReceta=null, $IdPuntoCarga, $FechaReceta, $IdCuenta, $IdServicio, $IdMedico, $detalles=[])
    {
        $receta = $IdReceta? Receta::find($IdReceta): new Receta();
        $receta->IdPuntoCarga = $IdPuntoCarga;
        $receta->FechaReceta = $FechaReceta;
        $receta->idCuentaAtencion = $IdCuenta;
        $receta->idServicioReceta = $IdServicio; 
        $receta->idMedicoReceta = $IdMedico;
        $receta->idEstado = 1; // Registrado
        $receta->save();

        $detalles = collect($detalles);

        $atencion = Atencion::firstWhere('IdCuentaAtencion', $IdCuenta);

        $IdTipoFinanciamiento = $atencion->IdFormaPago;

        $serviciosHos = CatalogoServicioHosp::query()
            ->where('IdTipoFinanciamiento', $IdTipoFinanciamiento)
            ->whereIn('IdProducto', $detalles->pluck('IdItem')->toArray())
            ->get();

        if($IdReceta) $receta->detalles()->delete(); //solo en modificar

        $detalles = $detalles->map(function($row) use ($serviciosHos){
            // consulta financiamiento del catalogo
            // $catFin = $serviciosHos->firstWhere('IdProducto', $row['IdItem']);
            // $row['Precio'] = $catFin->PrecioUnitario;

            $saldoActual = $row['saldoActual'] ?? 0;
            $precio = $row['Precio'] ?? 0;

            $body = [
                'idItem' => $row['IdItem'],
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

        $receta->detalles()->saveMany($detalles);
        $receta->load('detalles');
        // dd($receta->toArray());
        return $receta;
    }
}