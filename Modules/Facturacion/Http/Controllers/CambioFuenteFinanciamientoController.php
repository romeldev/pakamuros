<?php

namespace Modules\Facturacion\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\FacturacionServicioFinanciamiento;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Caja\Models\FactOrdenServicioPago;
use Modules\Facturacion\Models\TipoFinanciamiento;

class CambioFuenteFinanciamientoController extends Controller
{
    

    public function cambiarFinanciamiento(Request $request){

        $financiamientoNuevo = TipoFinanciamiento::find($request->fuenteFinanciamientoId);

        $atencion       = $atencion = Atencion::with(['tipoFinanciamiento'])->where('IdCuentaAtencion',$request->cuenta)->first();
        //$financiamiento = $atencion->tipoFinanciamiento;

        $this->recalculoServicio($atencion, $financiamientoNuevo);


    }

    public function recalculoServicio($atencion, $financiamientoNuevo){ //  POR TERMINAR

        $generaReciboPago = $financiamientoNuevo->GeneraPago == 1 ? true : false;
        $lbCreaCabeceraPagosParaSegurosQueNoCubre = $generaReciboPago;

        
        $master = collect(DB::connection('sigh')->select('EXEC FactOrdenServicioPagosPorIdCuentaAtencion ?', array($atencion->IdCuentaAtencion)));

        $ordenesPago= $master->filter(function ($item) {
            return $item->IdEstadoFacturacion <> "1";
        })->values();

        // Anula los Pagos Pendientes de Pagos -servicios

        $ordenesPagoPendiente = $master->filter(function ($item) {
            return $item->IdEstadoFacturacion == "1";
        })->values();
        $ordenesPagoIds = $ordenesPagoPendiente->pluck('idOrdenPago')->toArray();
        FactOrdenServicioPago::whereIn('idOrdenPago',$ordenesPagoIds)->update([
            'idComprobantePago'     => null,
            'idOrden'               => 0,
            'IdEstadoFacturacion'   => 9,

        ]);

        // Elimina datos de FINANCIAMIENTOS - servicios

        $data = collect(DB::connection('sigh')->select('EXEC FactOrdenServicioFiltraPorIdCuenta ?', array($atencion->IdCuentaAtencion)));
        $data2 = $data->filter(function ($item) {
            return $item->IdEstadoFacturacion == "1";
        })->values();

        foreach ($data2 as $orden) {
            $IdOrden = $orden->IdOrden;
            $factServFinan = FacturacionServicioFinanciamiento::where('idOrden',$orden->IdOrden)->get(); // agregar auditoria
            Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $factServFinan->idOrden, $factServFinan->getTable(), deviceName(), $factServFinan->toArray());
            $factServFinan = FacturacionServicioFinanciamiento::where('idOrden',$orden->IdOrden)->delete();


            foreach ($data2 as $orden2) {
                if($IdOrden != $orden2->IdOrden) continue;
                if (!$generaReciboPago) {
                    $result = DB::connection('sigh')->select('EXEC FactCatalogoServiciosSeleccionarPorIdYtipoFinanciamiento ?', array($orden2->IdProducto, $financiamientoNuevo->IdTipoFinanciamiento));
                    if(count($result)==0) $lbCreaCabeceraPagosParaSegurosQueNoCubre = true;
                }
            }            
        }

        // Agrega nuevos Pagos y Financiamientos -servicios

        foreach ($data2 as $ordenPago) {
            $IdOrden = $ordenPago->IdOrden;
            $lbNuevo = false;
            // esa orden de pago ya fue pagada o anulada
            if($ordenesPago->contains('IdOrden',$ordenPago->IdOrden)) $lbNuevo = true; // si existe en el registro

            if(!$lbNuevo){
                if($lbCreaCabeceraPagosParaSegurosQueNoCubre){

                    FactOrdenServicioPago::create([
                        'FechaCreacion'         => now(),
                        'IdEstadoFacturacion'   => 1,
                        'idOrden'               => $ordenPago->IdOrden,
                        'IdUsuario'             => auth()->id(),
                        'ImporteExonerado'      => 0.00

                    ]);
                    /*FacturacionServicioFinanciamiento::create([
                        'idOrden'               => '',
                        'idProducto'            => '',
                        'IdTipoFinanciamiento'  => '',
                        'idFuenteFinanciamiento'=> '',
                        'CantidadFinanciada'    => '',
                        'PrecioFinanciado'      => '',
                        'TotalFinanciado'       => '',
                        'FechaAutoriza'         => '',

                    ])*/

                }

                $detallePago = 0;

                
            }

            

        }

 
    }

    public function recalculoFarmacia(){

    }


}
