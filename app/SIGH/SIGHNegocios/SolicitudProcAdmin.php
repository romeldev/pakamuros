<?php

namespace App\SIGH\SIGHNegocios;

use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHCommon\SolicitudProcedimiento;

class SolicitudProcAdmin extends SolicitudProcedimiento {

    public static function saveData($FechaReceta, $IdCuenta, $detalles)
    {
        $detalles = collect($detalles);

        $tableIds = $detalles->filter( function ($item) {
            return $item['IdSolicitudProc'];
        })->pluck('IdSolicitudProc')->toArray();

        // elimina
        $deletes = SolicitudProcedimiento::where('IdCuenta', $IdCuenta)
            ->whereNotIn('IdSolicitudProc', $tableIds)
            ->delete();

        // crea o actualiza
        foreach($detalles as $detalle){
            $x = SolicitudProcedimiento::updateOrCreate(
                [
                    'IdProducto' => $detalle['IdProducto']
                ],
                [
                    'IdCuenta' => $IdCuenta,
                    'Cantidad' => $detalle['Cantidad'],
                    'Observación' => $detalle['Observacion'],
                    'FechaRegistro' => $FechaReceta,
                    'IdUsuario' => auth()->id(),
                    'Estado' => 1,
                ]
            );
        }
        // $cuenta = Atencion::firstWhere('IdCuentaAtencion', $IdCuenta);
        // dd($cuenta->solicitudesProcedimientos->toArray());
    }
}
