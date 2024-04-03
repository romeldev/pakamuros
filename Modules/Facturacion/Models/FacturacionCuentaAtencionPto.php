<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;
use App\Models\Parametros;
use App\Traits\HasCompositePrimaryKey;
use Awobaz\Compoships\Compoships;
use App\SIGH\Models\Common\Atencion;

class FacturacionCuentaAtencionPto extends ModelSIGH {
    use Compoships, HasCompositePrimaryKey;


    protected $table = 'FacturacionCuentasAtencionPtos';

    protected $primaryKey = ['idCuentaAtencion', 'idPuntoCarga'];

    protected $fillable = [
        'idCuentaAtencion',
        'idPuntoCarga',
        'TotalConsumos',
        'TotalPagos',
        'TotalPagosReembolso',
    ];

    protected $casts = [
        'idCuentaAtencion' => 'integer',
        'idPuntoCarga' => 'integer',
        'TotalConsumos' => 'float',
        'TotalPagos' => 'float',
        'TotalPagosReembolso' => 'float',
    ];



    public function CuentasAtencionPtosActualizar($request, int $idCuenta, bool $allCuentas = false, int $nroMinProceso = 0)
    {
        $param245 = $request->Parametros->where('IdParametro', 245)->first()->ValorTexto;
        $cuenta = Atencion::where('IdCuentaAtencion', $idCuenta)->first();
        $generaPago = $cuenta->tipoFinanciamiento->GeneraReciboPago;
        $totalConsumoCta = 0;
        $totalPagadoCta = 0;
        $totalExoneradoCta = 0;
        $totalReembolsaCta = 0;
        /**Limpia tablas de cabecera y detalle*/
        $param1 = Parametros::getValues([1])->lockForUpdate()->first();
        $param1->ValorInt = $idCuenta;
        $param1->save();
        FacturacionCuentaAtencionPto::where('idCuentaAtencion', $idCuenta)->delete();

        /** servicios */
        if ($generaPago) {
            $srvsPago = ServicioPago::whereHas('ordenServicioPago', function ($q) use ($idCuenta) {
                $q->whereHas('OrdenServicio', function ($q) use ($idCuenta) {
                    $q->where('IdCuentaAtencion', $idCuenta);
                })->where(function ($q) {
                    $q->where('IdEstadoFacturacion', '=', 1)
                        ->orWhere('IdEstadoFacturacion', '=', 4);
                });
            })->get();
        }else{
            $srvs = ServicioFinanciamiento::whereHas('OrdenServicio', function ($q) use ($idCuenta) {
                $q->where('IdCuentaAtencion', $idCuenta);
            })->where(function ($q) {
                $q->where('IdEstadoFacturacion', '=', 1)
                    ->orWhere('IdEstadoFacturacion', '=', 4);
            })->get();
        }

        dd('HGJ-PENDIENTE DE TERMINAR');
    }

}
