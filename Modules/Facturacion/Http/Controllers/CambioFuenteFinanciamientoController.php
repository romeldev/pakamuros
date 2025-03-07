<?php

namespace Modules\Facturacion\Http\Controllers;

use App\Services\Procedure;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\FacturacionServicioFinanciamiento;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoBienInsumoHosp;
use CreateFacturacionBienesPagosView;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Caja\Models\FactBienPago;
use Modules\Caja\Models\FactOrdenBien;
use Modules\Caja\Models\FactOrdenServicioPago;
use Modules\Facturacion\Models\CatalogoServicioHosp;
use Modules\Facturacion\Models\FacturacionBienFinanciamiento;
use Modules\Facturacion\Models\OrdenServicio;
use Modules\Facturacion\Models\PuntoCarga;
use Modules\Facturacion\Models\ServicioFinanciamiento;
use Modules\Facturacion\Models\ServicioPago;
use Modules\Facturacion\Models\TipoFinanciamiento;
use Modules\Farmacia\Models\FacturacionBienesDevoluciones;
use Modules\Farmacia\Models\Venta;

class CambioFuenteFinanciamientoController extends Controller
{
    use ValidatesRequests;

    public function cambiarFinanciamiento(Request $request){
        $this->validate($request, [
            'fuenteFinanciamientoId' => 'required',
            'productoPlanId' => 'required',
        ]);
        DB::connection('sigh')->beginTransaction();
        try {
            //$financiamientoNuevo = TipoFinanciamiento::find($request->fuenteFinanciamientoId);
            $financiamientoNuevo = TipoFinanciamiento::find($request->productoPlanId);

            $atencion       = $atencion = Atencion::with(['tipoFinanciamiento'])->where('IdCuentaAtencion',$request->cuenta)->first();
            $tipoFinanciamientoAnterior = $atencion->TipoFinanciamiento;
            
            if($atencion->IdFormaPago == $request->productoPlanId && $atencion->idFuenteFinanciamiento == $request->fuenteFinanciamientoId){
                return response()->json(['status' => 'ERROR', "message" => 'La nueva Fuente de Financiamiento debe ser diferente a la actual']);
            }
            //$financiamiento = $atencion->tipoFinanciamiento;
            $this->recalculoServicio($atencion, $financiamientoNuevo, $request->fuenteFinanciamientoId /*$request->productoPlanId*/);
            $this->recalculoFarmacia($atencion, $financiamientoNuevo, $request->fuenteFinanciamientoId /*$request->productoPlanId*/);
            $atencion->IdFormaPago = $financiamientoNuevo->IdTipoFinanciamiento;
            $atencion->idFuenteFinanciamiento = $request->fuenteFinanciamientoId; //$request->productoPlanId;
            $atencion->save();
            UtilAltaAdministrativa::facturacionCuentasAtencionPtosEliminarXcuenta($atencion->IdCuentaAtencion);
            UtilAltaAdministrativa::actualizarPuntosCarga($atencion->IdCuentaAtencion);
            $message = "Cta: ".$atencion->IdCuentaAtencion."  Nuev: ".$financiamientoNuevo->Descripcion." Ant: ".$tipoFinanciamientoAnterior->Descripcion;                                 
            Auditoria::AgregarV( auth()->id(), Auditoria::AGREGAR, $atencion->IdCuentaAtencion, 'Recalculó Cta', 613, deviceName(), $message);
            DB::connection('sigh')->commit();
            return response()->json(['status' => 'OK']);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e, 500);
        }
        

    }

    public function recalculoServicio($atencion, $financiamientoNuevo, $idFuenteFinanciamiento){ //  POR TERMINAR

        $generaReciboPago = $financiamientoNuevo->GeneraPago == 1 ? true : false;
        $lbCreaCabeceraPagosParaSegurosQueNoCubre = $generaReciboPago;
        $nuevoPlanConPreciosAntPlan = false;

        
        $master = collect(Procedure::FactOrdenServicioPagosPorIdCuentaAtencion($atencion->IdCuentaAtencion));// collect(DB::connection('sigh')->select('EXEC FactOrdenServicioPagosPorIdCuentaAtencion ?', array($atencion->IdCuentaAtencion)));
        //dd($master);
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

        $dataOrigen = Procedure::FactOrdenServicioFiltraPorIdCuenta($atencion->IdCuentaAtencion);// collect(DB::connection('sigh')->select('EXEC FactOrdenServicioFiltraPorIdCuenta ?', array($atencion->IdCuentaAtencion)));
        //dd($dataOrigen);
        $data = $dataOrigen->filter(function ($item) {
            return $item->IdEstadoFacturacion == "1"; //atendido
        })->values();
        //dd($data);
        $idOrdexAux = null;
        foreach ($data as $orden) {
            $idOrden = $orden->IdOrden;
            if($idOrdexAux != $idOrden){
                $factServFinan = FacturacionServicioFinanciamiento::where('idOrden',$idOrden);//->get(); // agregar auditoria
                Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $idOrden, 'FacturacionServicioFinanciamientos'/*$factServFinan->getTable()*/, deviceName(), $factServFinan->get()->toArray());
                //dd('elimina');
                $factServFinan->delete();
            }

            if (!$generaReciboPago) {
                //dd($financiamientoNuevo->IdTipoFinanciamiento);
                $result = Procedure::FactCatalogoServiciosSeleccionarPorIdYtipoFinanciamiento($orden->IdProducto, $financiamientoNuevo->IdTipoFinanciamiento);// DB::connection('sigh')->select('EXEC FactCatalogoServiciosSeleccionarPorIdYtipoFinanciamiento ?', array($orden->IdProducto, $financiamientoNuevo->IdTipoFinanciamiento));
                if(count($result)==0) $lbCreaCabeceraPagosParaSegurosQueNoCubre = true;
            }

            $idOrdexAux = $idOrden;
        }

        // Agrega nuevos Pagos y Financiamientos -servicios
        
        $factOrdenServicio = OrdenServicio::with(['serviciosDespacho'])
                                            ->where('IdCuentaAtencion',$atencion->IdCuentaAtencion)
                                            ->where('IdEstadoFacturacion',1)
                                            ->get();
        //dd($factOrdenServicio);
        foreach ($factOrdenServicio as $key => $orden) {
            $idOrden = $orden->IdOrden;
            $lbNuevo = false;
            //dd($ordenesPago->contains('IdOrden',$idOrden));
            if($ordenesPago->contains('IdOrden',$idOrden)) $lbNuevo = true; // se quito el !

            if($lbNuevo){ // esa orden de pago ya fue pagada o anulada
                //dd('ingresa');
                continue;
            }else{
                if($lbCreaCabeceraPagosParaSegurosQueNoCubre){
                    $ordenServicioPago = FactOrdenServicioPago::create([
                        'FechaCreacion'         => now(),
                        'IdEstadoFacturacion'   => 1, //registrado
                        'idOrden'               => $idOrden,
                        'IdUsuario'             => auth()->id(),
                        'ImporteExonerado'      => 0.00

                    ]);
                } // no guarda auditoria
            }

            $detallePago = 0;
            //dd($orden->serviciosDespacho);
            foreach ($orden->serviciosDespacho as $key => $despacho) {

                $creaDetallePagos = false;

                if(!$generaReciboPago){
                    $precioUnitarioServicio = -999;
    
                    $catalagoServicio = self::catalogoServicioHosp($despacho->IdProducto, $financiamientoNuevo->IdTipoFinanciamiento);
                    if($catalagoServicio) $precioUnitarioServicio = $catalagoServicio->PrecioUnitario;
    
                    if($precioUnitarioServicio <> -999){
    
                        if($precioUnitarioServicio > 0 && $orden->IdPuntoCarga == PuntoCarga::ADMISION_HOSP){
                            $precioUnitarioServicio = round($precioUnitarioServicio / 24, 4);
                        }
                        ServicioFinanciamiento::create([
                            'CantidadFinanciada' => $despacho->Cantidad,
                            'FechaAutoriza' => now(),
                            'idProducto' => $despacho->IdProducto,
                            'IdTipoFinanciamiento' => $financiamientoNuevo->IdTipoFinanciamiento,
                            'IdUsuarioAutoriza' => userId(),
                            'PrecioFinanciado' => $precioUnitarioServicio,
                            'TotalFinanciado' => round($despacho->Cantidad*$precioUnitarioServicio, 2),
                            'idFuenteFinanciamiento' => $idFuenteFinanciamiento,
                            'idOrden' => $idOrden
        
                        ]);
                        /*$despacho->Precio = $precioUnitarioServicio;
                        $despacho->Total = $despacho->Cantidad * $precioUnitarioServicio;
                        $despacho->save();*/
                        //exec AuditoriaAgregar @IdUsuarioAuditoria ,'A',@idOrden,'FacturacionServicioFinanciamientos'
                    }else $creaDetallePagos = true;
    
                    
                }

                if($generaReciboPago || $creaDetallePagos){
                    if($atencion->IdTipoFinanciamiento == 3 && $financiamientoNuevo->IdTipoFinanciamiento == 1 && $nuevoPlanConPreciosAntPlan){
                        // solo cuando es SOAT y pasa hacia PARTICULAR, -->solo si tiene el Check de "Pasa de Soat hacia PARTICULAR con Precios SOAT"
                        // '******toma precios SOAT
                        $catSerHosp = self::catalogoServicioHosp($despacho->IdProducto /*$orden->IdProducto*/, $atencion->IdTipoFinanciamiento);
                    }else{
                        $catSerHosp = self::catalogoServicioHosp($despacho->IdProducto /*$orden->IdProducto*/, $financiamientoNuevo->IdTipoFinanciamiento);
                    }
                    
                    if($catSerHosp){
    
                        $precioUnitario = $catSerHosp->PrecioUnitario;
                        if($precioUnitario > 0 && $orden->IdPuntoCarga == PuntoCarga::ADMISION_HOSP){
                            $precioUnitario = round($precioUnitario / 24, 4);
                        }
                        //dd($ordenServicioPago->idOrdenPago);
                        ServicioPago::create([
                            'Cantidad' => $despacho->Cantidad, // $orden->Cantidad,
                            'idProducto' => $despacho->IdProducto, //$orden->IdProducto,
                            'Precio' => $precioUnitario,
                            'Total' => round($precioUnitario * /*$orden->Cantidad*/ $despacho->Cantidad, 2),
                            'idOrdenPago' => $ordenServicioPago->idOrdenPago
    
                        ]); // no guarda auditoria

                        /*$despacho->Precio = $precioUnitario;
                        $despacho->Total = $despacho->Cantidad * $precioUnitario;
                        $despacho->save();*/
    
                        $detallePago = $detallePago + 1;
    
                    }

                }

            }

            if( !$generaReciboPago && $lbCreaCabeceraPagosParaSegurosQueNoCubre && $detallePago == 0){
                FactOrdenServicioPago::find($ordenServicioPago->idOrdenPago)->delete();
            }

        }

 
    }

    public function recalculoFarmacia($atencion, $financiamientoNuevo, $idFuenteFinanciamiento){

        $generaReciboPago = $financiamientoNuevo->GeneraPago == 1 ? true : false;
        $lbCreaCabeceraPagosParaSegurosQueNoCubre = $generaReciboPago;
        $ordenPagoMov = [];

        //$value = collect(Procedure::farmMovimientoVentasSeleccionarPorIdCuentaAtencion($atencion->IdCuentaAtencion));

        $farMovVentas =  Venta::with(['detalles','movimiento'])
                            ->where('idCuentaAtencion',$atencion->IdCuentaAtencion)
                            ->whereHas('movimiento', function($q){
                                $q->where('idEstadoMovimiento',1);
                            })
                            ->get();

        foreach ($farMovVentas as $key => $venta) {
            
            $factOrdenBien = FactOrdenBien::where('MovNumero', $venta->movNumero)
                                                ->where('MovTipo', $venta->movTipo)
                                                ->first();
            /*if(!$factOrdenBien){
                $factOrdenBien =  new FactOrdenBien();
                $factOrdenBien->idComprobantePago = 0;
                $factOrdenBien->idOrden = 0;
            }*/

            if(optional($factOrdenBien)->idComprobantePago > 0){
                //$nuevo = true;
                $ordenPagoMov[] =  $factOrdenBien->MovNumero;
            }/*else{

                $factOrdenBien->update([
                    'MovNumero' => "",
                    'idEstadoFacturacion' => 9 //anulado
                ]);
            }*/
            FacturacionBienFinanciamiento::where('MovNumero',$venta->movNumero)
                                            ->where('MovTipo',$venta->movTipo)
                                            ->delete();
            
            foreach ($venta->Detalles as $key => $detalle) {
                if(!$generaReciboPago){
                    $catalogoBien = self::catalogoBienHosp($detalle->idProducto, $financiamientoNuevo->IdTipoFinanciamiento);
                    if(!$catalogoBien) $lbCreaCabeceraPagosParaSegurosQueNoCubre = true;
                }
            }

                                        
        }

        // Agrega nuevos Pagos y Financiamientos -farmacia

        foreach ($farMovVentas as $key => $venta) {
            $lbNuevo = false;
            if(in_array($venta->MovNumero,$ordenPagoMov)) $lbNuevo = true; // se quito el !

            if($lbNuevo){ // esa orden de pago ya fue pagada o anulada
                continue;
            }else{
                if($lbCreaCabeceraPagosParaSegurosQueNoCubre){
                    $ordenBien = FactOrdenBien::create([
                        'FechaCreacion'         => now(),
                        'idCuentaAtencion'      => $atencion->IdCuentaAtencion,
                        'idEstadoFacturacion'   => 1,
                        'IdPaciente'            => $venta->idPaciente,
                        'idPreventa'            => null,
                        'idPuntoCarga'          => 5,
                        'idUsuario'             => userId(),
                        'MovNumero'             => $venta->movNumero,
                        'MovTipo'               => $venta->movTipo,
                        'ImporteExonerado'      => 0,

                    ]);
                } // no guarda auditoria
            }

            $detallePago = 0;
            foreach ($venta->detalles as $key => $ventaDetalle) {

                $devoluciones = FacturacionBienesDevoluciones::where('MovNumero', $ventaDetalle->MovNumero)
                                                ->where('MovTipo', $ventaDetalle->MovTipo)
                                                ->where('idProducto', $ventaDetalle->idProducto)
                                                ->sum('CantidadAdevolver');
                
                $creaDetallePagos = false;

                if(!$generaReciboPago){
                    $catalogoBien = self::catalogoBienHosp($ventaDetalle->idProducto, $financiamientoNuevo->IdTipoFinanciamiento);
                    if($catalogoBien){
                        $cantidad = $ventaDetalle->cantidad - $devoluciones;
                        FacturacionBienFinanciamiento::create([
                            'CantidadFinanciada' =>  $cantidad,
                            'FechaAutoriza' => now(),
                            'IdProducto'  => $ventaDetalle->idProducto,
                            'IdTipoFinanciamiento' => $financiamientoNuevo->IdTipoFinanciamiento,
                            'IdUsuarioAutoriza' => userId(),
                            'PrecioFinanciado' => $catalogoBien->PrecioUnitario,
                            'TotalFinanciado' =>  round( $cantidad * $catalogoBien->PrecioUnitario , 2),
                            'idFuenteFinanciamiento' => $idFuenteFinanciamiento,
                            'MovNumero' => $venta->movNumero,
                            'MovTipo' => $venta->movTipo,

                        ]);
                    }else $creaDetallePagos = true;
                }

                if($generaReciboPago || $creaDetallePagos){
                    $catalogoBien = self::catalogoBienHosp($ventaDetalle->idProducto, $financiamientoNuevo->IdTipoFinanciamiento);
                    if($catalogoBien){
                        $cantidad = $ventaDetalle->cantidad - $devoluciones;
                        FactBienPago::create([
                            'CantidadPagar' => $cantidad,
                            'IdProducto' => $ventaDetalle->idProducto,
                            'PrecioVenta' => $catalogoBien->PrecioUnitario,
                            'TotalPagar' => round( $cantidad * $catalogoBien->PrecioUnitario, 2),
                            'IdOrden' => $ordenBien->idOrden

                        ]);
                    }else $detallePago = $detallePago + 1;
                }
                
            }

            if(!$generaReciboPago && $lbCreaCabeceraPagosParaSegurosQueNoCubre && $detallePago > 0){
                FactOrdenBien::find($ordenBien->idOrden)->delete();
            }
        }

    }

    public static function catalogoServicioHosp($idProducto, $idTipoFinanciamiento){

        return CatalogoServicioHosp::where('IdProducto', $idProducto)
                ->where('IdTipoFinanciamiento',$idTipoFinanciamiento)
                ->first();
    }

    public static function catalogoBienHosp($idProducto, $idTipoFinanciamiento){

        return CatalogoBienInsumoHosp::where('IdProducto', $idProducto)
                ->where('IdTipoFinanciamiento',$idTipoFinanciamiento)
                ->first();
    }


}
