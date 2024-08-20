<?php

namespace Modules\Facturacion\Http\Controllers;

use App\Services\Procedure;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\FacturacionServicioFinanciamiento;
use App\SIGH\Models\Facturacion\OrdenServicioPago;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Caja\Models\FactOrdenServicioPago;
use Modules\Facturacion\Models\CatalogoServicioHosp;
use Modules\Facturacion\Models\PuntoCarga;
use Modules\Facturacion\Models\ServicioFinanciamiento;
use Modules\Facturacion\Models\ServicioPago;
use Modules\Facturacion\Models\TipoFinanciamiento;

class CambioFuenteFinanciamientoController extends Controller
{
    

    public function cambiarFinanciamiento(Request $request){

        //dd($request->all());
        $financiamientoNuevo = TipoFinanciamiento::find($request->fuenteFinanciamientoId);

        $atencion       = $atencion = Atencion::with(['tipoFinanciamiento'])->where('IdCuentaAtencion',$request->cuenta)->first();
        $financiamiento = $atencion->tipoFinanciamiento;
        dd($financiamiento);
        $this->recalculoServicio($atencion, $financiamientoNuevo, $request->productoPlanId);
        $this->recalculoFarmacia($atencion, $financiamientoNuevo, $request->productoPlanId);


    }

    public function recalculoServicio($atencion, $financiamientoNuevo, $idFuenteFinanciamiento){ //  POR TERMINAR

        $generaReciboPago = $financiamientoNuevo->GeneraPago == 1 ? true : false;
        $lbCreaCabeceraPagosParaSegurosQueNoCubre = $generaReciboPago;
        $nuevoPlanConPreciosAntPlan = false;

        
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

        ]); // no se esta guardando auditoria

        // Elimina datos de FINANCIAMIENTOS - servicios

        $dataOrigen = collect(DB::connection('sigh')->select('EXEC FactOrdenServicioFiltraPorIdCuenta ?', array($atencion->IdCuentaAtencion)));
        $data = $dataOrigen->filter(function ($item) {
            return $item->IdEstadoFacturacion == "1"; //atendido
        })->values();

        $idOrdexAux = null;
        foreach ($data as $orden) {
            $idOrden = $orden->IdOrden;
            if($idOrdexAux != $idOrden){
                $factServFinan = FacturacionServicioFinanciamiento::where('idOrden',$idOrden)->get(); // agregar auditoria
                Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $idOrden, $factServFinan->getTable(), deviceName(), $factServFinan->toArray());
                $factServFinan->delete();
            }

            if (!$generaReciboPago) {
                $result = DB::connection('sigh')->select('EXEC FactCatalogoServiciosSeleccionarPorIdYtipoFinanciamiento ?', array($orden->IdProducto, $financiamientoNuevo->IdTipoFinanciamiento));
                if(count($result)==0) $lbCreaCabeceraPagosParaSegurosQueNoCubre = true;
            }

            $idOrdexAux = $idOrden;
        }

        // Agrega nuevos Pagos y Financiamientos -servicios
        $idOrdexAux = null;
        $tamanio = count($data);
        foreach ($data as $index => $orden) {
            $idOrden = $orden->IdOrden;
            $lbNuevo = false;

            //if($idOrdexAux != $idOrden){
                // esa orden de pago ya fue pagada o anulada
            if($ordenesPago->contains('IdOrden',$idOrden)) $lbNuevo = true; // si existe en el registro

            if($lbNuevo){
                $newIndex = $index + 1;
                if($newIndex >= ($tamanio-1)){
                    $ordenNext = $orden[$newIndex];
                    while($idOrden == $ordenNext->IdOrden){
                        $index= $index + 1;
                        if( $index+1 > ($tamanio-1)) break;
                        $ordenNext = $orden[$index + 1];
                    }
                }
                
                continue;
            }else{
                if($lbCreaCabeceraPagosParaSegurosQueNoCubre){
                    FactOrdenServicioPago::create([
                        'FechaCreacion'         => now(),
                        'IdEstadoFacturacion'   => 1, //registrado
                        'idOrden'               => $idOrden,
                        'IdUsuario'             => auth()->id(),
                        'ImporteExonerado'      => 0.00

                    ]);
                } // no guarda auditoria

            }
            //}
            
            // ---------------------------------   do whihle -----------------------------
            $detallePago = 0;

            $ordenNext = $orden[$index + 1];

            while($idOrden == $ordenNext->IdOrden){
                $index= $index + 1;
            }

            $creaDetallePagos = false;

            if(!$generaReciboPago){
                $precioUnitarioServicio = -999;

                $catalagoServicio = self::catalogoServicioHosp($orden->IdProducto, $financiamientoNuevo->IdTipoFinanciamiento);
                if($catalagoServicio) $precioUnitarioServicio = $catalagoServicio->PrecioUnitario;

                if($precioUnitarioServicio <> -999){

                    if($precioUnitarioServicio > 0 && $orden->IdPuntoCarga == PuntoCarga::ADMISION_HOSP){
                        $precioUnitarioServicio = round($precioUnitarioServicio / 24, 4);
                    }
                    ServicioFinanciamiento::create([
                        'CantidadFinanciada' => $orden->Cantidad,
                        'FechaAutoriza' => now(),
                        'idProducto' => $orden->IdProducto,
                        'IdTipoFinanciamiento' => $financiamientoNuevo->IdTipoFinanciamiento,
                        'IdUsuarioAutoriza' => userId(),
                        'PrecioFinanciado' => $precioUnitarioServicio,
                        'TotalFinanciado' => round($orden->Cantidad*$precioUnitarioServicio, 2),
                        'idFuenteFinanciamiento' => $idFuenteFinanciamiento,
                        'idOrden' => $idOrden
    
                    ]);
                    //exec AuditoriaAgregar @IdUsuarioAuditoria ,'A',@idOrden,'FacturacionServicioFinanciamientos'
                }else $creaDetallePagos = true;

                
            }

            if($generaReciboPago || $creaDetallePagos){
                
                if($atencion->IdTipoFinanciamiento == 3 && $financiamientoNuevo->IdTipoFinanciamiento == 1 && $nuevoPlanConPreciosAntPlan){
                    // solo cuando es SOAT y pasa hacia PARTICULAR, -->solo si tiene el Check de "Pasa de Soat hacia PARTICULAR con Precios SOAT"
                    // '******toma precios SOAT
                    $catSerHosp = self::catalogoServicioHosp($orden->IdProducto, $atencion->IdTipoFinanciamiento);
                }else{
                    $catSerHosp = self::catalogoServicioHosp($orden->IdProducto, $financiamientoNuevo->IdTipoFinanciamiento);
                }

                if($catSerHosp){

                    $precioUnitario = $catSerHosp->PrecioUnitario;
                    if($precioUnitario > 0 && $orden->IdPuntoCarga == PuntoCarga::ADMISION_HOSP){
                        $precioUnitario = round($precioUnitario / 24, 4);
                    }

                    ServicioPago::create([
                        'Cantidad' => $orden->Cantidad,
                        'idProducto' => $orden->IdProducto,
                        'Precio' => $precioUnitario,
                        'Total' => round($precioUnitario * $orden->Cantidad, 2),
                        'idOrdenPago' => $idOrden

                    ]); // no guarda auditoria

                    $detallePago = $detallePago + 1;

                }
            }

            // ---------------- fin do while --------------------

            $ordenNext = $orden[$index+1];
            if( $idOrden != $ordenNext->IdOrden){
                if( !$generaReciboPago && $lbCreaCabeceraPagosParaSegurosQueNoCubre && $detallePago == 0){
                    FactOrdenServicioPago::find($idOrden)->delete();
                }
            }
            
            $idOrdexAux = $idOrden;

        }

 
    }

    public function recalculoFarmacia($atencion, $financiamientoNuevo, $idFuenteFinanciamiento){

        $value = collect(Procedure::farmMovimientoVentasSeleccionarPorIdCuentaAtencion($atencion->IdCuentaAtencion));
        $data = $value->filter(function ($item) {
            return $item->idEstadoMovimiento == "1";
        })->values();

    }

    public static function catalogoServicioHosp($idProducto, $idTipoFinanciamiento){

        return CatalogoServicioHosp::where('IdProducto', $idProducto)
                ->where('IdTipoFinanciamiento',$idTipoFinanciamiento)
                ->first();
    }


}
