<?php

namespace Modules\Caja\Http\Controllers;

use App\Http\Controllers\Facturacion\IntegracionFacturacionController;
use App\Http\Controllers\Facturacion\IntegracionFacturacionFarmaciaController;
use App\Jobs\NuevoComprobante;
use App\Jobs\NuevoComprobanteFarmacia;
use App\Models\Atencion;
use App\Models\Auditoria;
use Modules\Farmacia\Models\FarmMovimiento;
use Modules\Farmacia\Models\FarmMovimientoDetalle;
use Modules\Farmacia\Models\Venta;
use Modules\Farmacia\Models\FarmMovimientoVentaDetalle;
use App\Models\Facturacion\HGJFacturacionElectronicaControl;
use App\SIGH\Models\Facturacion\ServicioDespacho;
use Carbon\Carbon;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\SIGH\Models\Common\Receta;
use Modules\Caja\Http\Requests\ComprobanteStoreRequest;
use Modules\Caja\Http\Requests\NotaCreditoRequest;
use Modules\Caja\Http\Resources\ComprobanteDocResource;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Caja\Models\CajaDevoluciones;
use Modules\Caja\Models\ComprobanteDatoAdicional;
use Modules\Caja\Models\Documento;
use Modules\Caja\Models\FactOrdenBien;
use Modules\Caja\Models\FactOrdenServicio;
use Modules\Caja\Models\FactOrdenServicioPago;
use Modules\Caja\Models\FactServicioPago;
use Modules\Common\Models\Parametro;
use Modules\Farmacia\Models\FarmPreVenta;
use Modules\Farmacia\Models\Saldo;
use Modules\Farmacia\Models\SaldoDetallado;
use Modules\Farmacia\Models\TipoDocumento;

class DocumentController extends Controller
{
    public function registrarNotaCredito(NotaCreditoRequest $request)
    {

        $idCajero           = auth()->user()->IdEmpleado;
        $idGestionCaja      = $request->IdGestionCaja;
        $idComprobantePago  = $request->IdComprobantePago;
        $idTipoNota         = $request->IdTipoNota;
        $motivoNota         = $request->motivoNota;
        $objComprobante = CajaComprobantePago::find($idComprobantePago);

        try {

            if ($objComprobante->idFarmacia) {
                $objetoFacturador = new IntegracionFacturacionFarmaciaController();
            } else {
                $objetoFacturador = new IntegracionFacturacionController();
            }

            $respuesta = $objetoFacturador->newCreditNote($idComprobantePago, $idTipoNota, $motivoNota, $idCajero, $idGestionCaja);
            $respuesta = json_decode($respuesta);

            if ($respuesta->success) {
                // Agregar URL del sitio web
                $configuracion      = app('config')->get('facturacion');
                $respuesta->url = $configuracion['url'];

                // Realizar cambios sobre el comprobante
                $objComprobante->IdEstadoComprobante = ($idTipoNota == '01') ? 9 : 6;
                $objComprobante->save();

                // Datos de nota de credito son guardados en la tabla CajaDevoluciones
                $cajaDevolucion = new CajaDevoluciones();
                $cajaDevolucion->idComprobantePago = $idComprobantePago;
                $cajaDevolucion->montoDevuelto = $objComprobante->Total;
                $cajaDevolucion->montoTotal = $objComprobante->Total;
                $cajaDevolucion->idUsuario = $idCajero;
                $cajaDevolucion->fechaDevolucion = dateFormat(Carbon::now(), 'd-m-Y H:i:s');
                $cajaDevolucion->motivo = $motivoNota;
                $cajaDevolucion->IdGestionCaja = $idGestionCaja;
                $cajaDevolucion->IdEstadoComprobante = $objComprobante->IdEstadoComprobante;
                $cajaDevolucion->notaCreditoNumero = $respuesta->data->number;
                $cajaDevolucion->external_id = $respuesta->data->external_id;
                $cajaDevolucion->save();

                $factEmisionControl = HGJFacturacionElectronicaControl::where('idComprobantePago', $idComprobantePago)->first();
                $factAnulacionControl = $factEmisionControl->replicate();
                $factAnulacionControl->tipo_operacion = 2;
                $factAnulacionControl->fecha = dateFormat(Carbon::now(), 'd-m-Y H:i:s');
                $factAnulacionControl->respuesta = json_encode($respuesta);
                $factAnulacionControl->save();
                //
                $objComprobante->fresh();
                $objComprobante = new ComprobanteDocResource($objComprobante);

                return response()->json($objComprobante);
            } else {
                $mensaje = $respuesta->message ?? '';
                throw new \Exception("Ha ocurrido un error al momento de generar la nota de crédito. Contactar con el área de Informática. Error: $mensaje");
            }
        } catch (\Exception $e) {
            throw $e;
            response()->json($e->getMessage(), 500);
        }
    }

    public function store(ComprobanteStoreRequest $request)
    {
        if ((float)$request->Total <= 0) {
            throw new \Exception("No se puede registrar un comprobante con total menor o igual a 0");
        }
        $serie = $request->NroSerie;
        $nrocomprobante = $request->NroComprobante;
        $comprobante = CajaComprobantePago::whereSerie($serie)->WhereNroDocumento($nrocomprobante)->first();
        if ($comprobante) {
            return response()->json(['message' => 'EL COMPROBANTE YA EXISTE'], 500);
        }
        $currentDate = Carbon::now()->format('Y-m-d H:i:s');
        $currentDateAlter = Carbon::now()->format('d-m-Y H:i:s');
        $idEmpleado = auth()->user()->IdEmpleado;
        $idPreventa = $request->IdPreventa;
        $detalles = $request->detalles;
        $sendApiFact = Parametro::findKey('FACTURACION.ENVIO_AUTOMATICO') === 'S';
        DB::connection('sigh')->beginTransaction();
        try {
            $request->merge([
                'IdCajero' => $idEmpleado,
                'NroDocumento' => cajaDocNumeroFormat($nrocomprobante),
                'FechaCobranza' => $currentDate,
                'IdTipoOrden' => $request->IdTipoOrden ?? 1,
            ]);
            $documentoLocked = Documento::WhereCaja($request->idCaja)->WhereTipo($request->IdTipoComprobante)->lockForUpdate()->first();
            //CajaComprobantesPagoAgregar
            $comprobante = new CajaComprobantePago($request->all());
            $comprobante->save();
            //DATOS ADICIONALES
            $datoAdicional = new ComprobanteDatoAdicional($request->all());
            $datoAdicional->IdComprobantePago = $comprobante->IdComprobantePago;
            $datoAdicional->save();
            // END DATOS ADICIONALES
            $factControl = new HGJFacturacionElectronicaControl();
            $factControl->id_tipo_comprobante = $request->IdTipoComprobante;
            $factControl->idComprobantePago = $comprobante->IdComprobantePago;
            $factControl->tipo_operacion = 1;
            $factControl->enviado = 0;
            //$factControl->fecha = $currentDate;
            $factControl->origen = isset($request->idFarmacia) ? 'FARMACIA' : 'CAJA';
            //FARMACIA
            if ($request->idFarmacia) {
                $query = FactOrdenBien::query();
                $ordenFarm = $query->with('paciente', 'puntoCarga', 'atencion')->pendientePago()
                    ->where('idPreventa', $idPreventa)
                    ->orderByDesc('FechaCreacion')
                    ->lockForUpdate()->first();
                //FarmDevuelveYactualizaCorrelativosDeDocumentosES
                $numDoc = TipoDocumento::devuelveYActualizaCorrelativo(2);
                //farmMovimientoAgregar
                $farMov = new FarmMovimiento();
                $farMov->MovNumero          = $numDoc;
                $farMov->MovTipo            = 'S';
                $farMov->idAlmacenOrigen    = $request->idFarmacia;
                $farMov->idAlmacenDestino   = 0;
                $farMov->idTipoConcepto     = 10;
                $farMov->DocumentoIdtipo    = 26;
                $farMov->DocumentoNumero    = $serie . "-" . cajaDocNumeroFormat($nrocomprobante);
                $farMov->Total              = $request->Total;
                $farMov->idUsuario          = $ordenFarm->idUsuario;
                $farMov->fechaCreacion      = $currentDateAlter;
                $farMov->idEstadoMovimiento = 1;
                $farMov->save();
                /* DETALLES */
                $prod_ids = array_column($detalles, 'IdProducto');
                $all_saldos = SaldoDetallado::whereProductoIn($prod_ids)->whereAlmacen($request->idFarmacia)
                    ->WhereHasSaldo()->lockForUpdate()->get();
                foreach ($detalles as &$detalle) {
                    //find saldos
                    $saldos = $all_saldos->where('idProducto', $detalle['IdProducto']);
                    $detalle['saldos'] = $saldos;
                }
                //farmPreVentaModificar
                $farmPreventa = FarmPreVenta::lockForUpdate()->find($idPreventa);
                $farmPreventa->idEstadoPreVenta = 2;
                $farmPreventa->save();
                //farmMovimientoVentasAgregar
                $farMovVta = new Venta();
                $farMovVta->movNumero   = $numDoc;
                $farMovVta->movTipo     = 'S';
                $farMovVta->tipoVenta   = 'P';
                $farMovVta->idPreVenta  = $idPreventa;
                $farMovVta->idTipoFinanciamiento    = 1;
                $farMovVta->idFuenteFinanciamiento  = 1;
                $farMovVta->idPrescriptor        = $farmPreventa->idPrescriptor;
                $farMovVta->idTipoReceta         = $farmPreventa->idTipoReceta;
                $farMovVta->idDiagnostico        = $farmPreventa->idDiagnostico;
                $farMovVta->idCuentaAtencion     = $farmPreventa->idCuentaAtencion;
                $farMovVta->idPaciente           = $farmPreventa->idPaciente;
                $farMovVta->FechaHoraPrescribe   = $farmPreventa->FechaHoraPrescribe;
                $farMovVta->IdPaquete            = 0;
                if ($ordenFarm->atencion) {
                    $farMovVta->IdServicioPaciente = $ordenFarm->atencion->IdServicioIngreso;
                }
                $farMovVta->save();
                //FactOrdenesBienesModificar
                $ordenFarm->idComprobantePago   = $comprobante->IdComprobantePago;
                $ordenFarm->MovNumero           = $numDoc;
                $ordenFarm->MovTipo             = 'S';
                $ordenFarm->idEstadoFacturacion = 4;
                $ordenFarm->save();

                $this->storeDetailsFarm($detalles, $numDoc,  $currentDateAlter);
                $factControl->save();
                //new NuevoComprobanteFarmacia job
                if ($sendApiFact) {
                    $job = new NuevoComprobanteFarmacia($comprobante->IdComprobantePago);
                    dispatch($job);
                }
            } elseif ($request->IdOrdenPago) {
                $IdOrdenPago = $request->IdOrdenPago;
                $ordenSrv = FactOrdenServicio::with('servicioPago.pagos', 'paciente', 'atencion')->pendientePago()
                    ->whereHas('servicioPago', function ($q) use ($IdOrdenPago) {
                        $q->where('idOrdenPago', $IdOrdenPago);
                    })
                    ->orderByDesc('FechaCreacion')->first();
                //FactOrdenServicioPagosModificar
                $srvPago = $ordenSrv->servicioPago;
                $srvPago->idComprobantePago = $comprobante->IdComprobantePago;
                $srvPago->IdEstadoFacturacion = 4;
                $srvPago->save();
                //FactOrdenServicioModificar
                $ordenSrv->IdEstadoFacturacion = 4;
                $ordenSrv->save();
                $factControl->save();
                if ($sendApiFact) {
                    $job = new NuevoComprobante($comprobante->IdComprobantePago);
                    dispatch($job);
                }
            } else {
                //FactOrdenServicioAgregar1
                $ordenSrv = new FactOrdenServicio();
                $ordenSrv->IdPuntoCarga = 99;
                $ordenSrv->IdPaciente = $request->IdPaciente;
                $ordenSrv->IdCuentaAtencion = $request->IdCuentaAtencion;
                $atencion = Atencion::where('IdCuentaAtencion', $request->IdCuentaAtencion)->first();
                if ($atencion) {
                    $ordenSrv->IdServicioPaciente = $atencion->IdServicioIngreso;
                    $ordenSrv->idFuenteFinanciamiento = $atencion->idFuenteFinanciamiento;
                }
                $ordenSrv->idTipoFinanciamiento = $request->idTipoFinanciamiento;
                $ordenSrv->FechaCreacion = $currentDate;
                $ordenSrv->IdUsuario = $idEmpleado;
                $ordenSrv->FechaDespacho = $currentDate;
                $ordenSrv->IdUsuarioDespacho = $idEmpleado;
                $ordenSrv->IdEstadoFacturacion = 4;
                $ordenSrv->save();
                //FactOrdenServicioPagosAgregar
                $ordenSrvPago = new FactOrdenServicioPago();
                $ordenSrvPago->idComprobantePago = $comprobante->IdComprobantePago;
                $ordenSrvPago->idOrden = $ordenSrv->IdOrden;
                $ordenSrvPago->FechaCreacion = $currentDate;
                $ordenSrvPago->IdUsuario = $idEmpleado;
                $ordenSrvPago->IdEstadoFacturacion = 4;
                $ordenSrvPago->ImporteExonerado = 0;
                $ordenSrvPago->idUsuarioExonera = $request->IdUsuarioExonera || 0;
                $ordenSrvPago->save();
                //(SGH)UPDATE CAJACOMPROBANTEPAGO
                $comprobante->IdOrdenPago = $ordenSrvPago->idOrdenPago;
                $comprobante->save();
                $datoAdicional->IdOrdenPago = $comprobante->idOrdenPago;
                $datoAdicional->save();
                //DETALLES
                foreach ($detalles as $detalle) {
                    //FacturacionServicioDespachoAgregar
                    $srvDespacho = new ServicioDespacho();
                    $srvDespacho->idOrden = $ordenSrv->IdOrden;
                    $srvDespacho->IdProducto = $detalle['IdProducto'];
                    $srvDespacho->Cantidad = $detalle['Cantidad'];
                    $srvDespacho->Precio = $detalle['PrecioUnitario'];
                    $srvDespacho->Total = $detalle['Total'];
                    $srvDespacho->save();
                    //FacturacionServicioPagosAgregar
                    $srvPago = new FactServicioPago();
                    $srvPago->idOrdenPago = $ordenSrvPago->idOrdenPago;
                    $srvPago->IdProducto = $detalle['IdProducto'];
                    $srvPago->Cantidad = $detalle['Cantidad'];
                    $srvPago->Precio = $detalle['PrecioUnitario'];
                    $srvPago->Total = $detalle['Total'];
                    $srvPago->save();
                }
                $factControl->save();
                //ActualizaRecetaCabecerarXEstadoYComprobantePago
                if ($request->IdReceta) {
                    $receta = Receta::find($request->IdReceta);
                    $receta->IdEstado = 3;
                    $receta->idComprobantePago = $comprobante->IdComprobantePago;
                    $receta->save();
                }

                if ($sendApiFact) {
                    $job = new NuevoComprobante($comprobante->IdComprobantePago);
                    dispatch($job);
                }
            }
            $nrocomprobante++;
            $documentoLocked->actualizarNroDocumento($nrocomprobante);
            // $nrocomprobante++;
            // $newNroCompro = cajaDocNumeroFormat($nrocomprobante);
            // Documento::incrementCorrelativo($request->idCaja, $request->IdTipoComprobante, $serie, $newNroCompro);
            Auditoria::RegistrarVSIGH('CajaComprobantesPago',  $comprobante->IdComprobantePago, $idEmpleado, 'A', $comprobante->RazonSocial, 702);
            DB::connection('sigh')->commit();
        } catch (\Throwable $th) {
            DB::connection('sigh')->rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
        return response()->json($comprobante);
    }

    private function storeDetailsFarm(array $detalles, $movNumero, $currentDateAlter)
    {
        $itemNumber = 1;
        foreach ($detalles as $detalle) {
            //farmMovimientoDetalleAgregar
            $saldos = $detalle['saldos'];
            $stock_total = $saldos->sum('Cantidad');
            if ($stock_total < $detalle['Cantidad']) {
                throw new \Exception("No hay suficiente stock del producto {$detalle['Codigo']}");
            }
            $cantOriginal = $detalle['Cantidad'];
            foreach ($saldos as $saldo) {
                $fechaVenc = $saldo->FechaVencimiento->format('d-m-Y H:i:s');
                $farmMovDet = new FarmMovimientoDetalle();
                $farmMovDet->MovNumero      = $movNumero;
                $farmMovDet->MovTipo        = 'S';
                $farmMovDet->idProducto     = $detalle['IdProducto'];
                $farmMovDet->Precio           = $detalle['Precio'];
                $farmMovDet->Lote             = $saldo->Lote;
                $farmMovDet->FechaVencimiento = $fechaVenc;
                $farmMovDet->IdTipoSalidaBienInsumo = $saldo->IdTipoSalidaBienInsumo;
                $farmMovDet->Item            = $itemNumber;
                $itemNumber++;
                if ($saldo->Cantidad >= $detalle['Cantidad']) {
                    //FarmActualizaSaldosPorProducto
                    $saldo->Cantidad -= $detalle['Cantidad'];
                    Saldo::actualizaSaldosPorProducto('S', $saldo->idAlmacen, $saldo->idProducto, $saldo->Lote, $fechaVenc, $detalle['Cantidad'], $detalle['Precio'], $saldo->IdTipoSalidaBienInsumo);
                    Saldo::actualizaSaldosMensual('S', $saldo->idAlmacen, $saldo->idProducto, $detalle['Cantidad'], $currentDateAlter, $saldo->Lote, $fechaVenc, $detalle['Precio'], $saldo->IdTipoSalidaBienInsumo);

                    $farmMovDet->Cantidad         = (int)$detalle['Cantidad'];
                    $farmMovDet->Total            = $detalle['Total'];
                    $farmMovDet->save();
                    break;
                } else {
                    //FarmActualizaSaldosPorProducto
                    $cantidadActual = $saldo->Cantidad;
                    $detalle['Cantidad'] -= $cantidadActual;
                    $saldo->Cantidad = 0;

                    Saldo::actualizaSaldosPorProducto('S', $saldo->idAlmacen, $saldo->idProducto, $saldo->Lote, $fechaVenc, $cantidadActual, $detalle['Precio'], $saldo->IdTipoSalidaBienInsumo);
                    Saldo::actualizaSaldosMensual('S', $saldo->idAlmacen, $saldo->idProducto, $cantidadActual, $currentDateAlter, $saldo->Lote, $fechaVenc, $detalle['Precio'], $saldo->IdTipoSalidaBienInsumo);

                    //$saldo->save();

                    $farmMovDet->Cantidad         = (int)$cantidadActual;
                    $farmMovDet->Total            = $cantidadActual * $detalle['Precio'];
                    $farmMovDet->save();
                }
            }
            //farmMovimientoVentasDetalleAgregar
            $farmMovVtaDet = new FarmMovimientoVentaDetalle();
            $farmMovVtaDet->MovNumero = $movNumero;
            $farmMovVtaDet->MovTipo = 'S';
            $farmMovVtaDet->idProducto = $detalle['IdProducto'];
            $farmMovVtaDet->cantidad = $cantOriginal;
            $farmMovVtaDet->precio = $detalle['Precio'];
            $farmMovVtaDet->total = $detalle['Total'];
            $farmMovVtaDet->save();
        }
    }
}
