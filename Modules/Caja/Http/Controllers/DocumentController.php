<?php

namespace Modules\Caja\Http\Controllers;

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
use Modules\Caja\Jobs\ComprobantePagoJob;
use Modules\Caja\Models\CajaComprobantePago;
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
use App\Models\Parametros;
use Modules\Caja\Models\ComprobanteDetalle;
use Illuminate\Support\Collection;
use Modules\Farmacia\Models\RegistroSanitario;
use Illuminate\Validation\ValidationException;

class DocumentController extends Controller
{
    public function __construct()
    {
        $this->middleware('caja.input.request:ventaFarm,api', ['only' => ['store']]);
    }

    public function store(ComprobanteStoreRequest $request)
    {
        $totalDetalles = array_sum(array_column($request->detalles, 'Total'));
        $totalCal = $totalDetalles - ($request->PagoCuenta ?? 0);
        $totalCal -= ($request->Exoneraciones ?? 0);
        $totalCal = round($totalCal, 2);
        //calc igv
        $igv = (float)Parametros::findKey('FACTURACION.IGV');
        $igv = $igv ?? 0;
        $igv_medicamento = (float)Parametros::findKey('FACTURACION.IGV_MEDICAMENTO');
        $igv_medicamento = $igv_medicamento ?? 0;
        $igvCal = $totalCal * $igv;
        if (isset($request->IdPreventa) && $request->IdPreventa > 0) {
            $igvCal = $totalCal * $igv_medicamento;
        }
        $igvCal = round($igvCal, 2);
        $subTotal = $totalCal - $igvCal;
        $subTotal = round($subTotal, 2);
        $request->merge([
            'SubTotal' => $subTotal,
            'IGV' => $igvCal,
            'Total' => $totalCal,
        ]);

        $exoneracion_total = $request->Exoneraciones ?? 0;
        $esExonerado = ($totalDetalles - $exoneracion_total) === 0;
        if ((float)$request->Total == 0 && !$esExonerado) {
            throw new \Exception("No se puede registrar un comprobante con total igual a 0");
        }
        if ((float)$request->Total < 0) {
            throw new \Exception("No se puede registrar un comprobante con total menor a 0");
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
            $TipoDetalle = isset($request->idFarmacia) ? 'B' : 'S';
            $billDetalles = $this->buildBillDetails($detalles, $TipoDetalle);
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
                $farMov->LockWeb            = 1;
                $farMov->save();
                //update bill details
                $billDetalles = $this->buildFarmBillDetails($detalles, $TipoDetalle);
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

                $this->storeDetailsFarm($detalles, $numDoc,  $currentDateAlter, $farMov->DocumentoNumero);
                $factControl->save();
            } elseif ($request->IdOrdenPago) {
                $IdOrdenPago = $request->IdOrdenPago;
                $ordenSrv = FactOrdenServicio::with('servicioPago.pagos', 'paciente', 'atencion')
                    // ->PendientePago()
                    ->whereHas('servicioPago', function ($q) use ($IdOrdenPago) {
                        $q->where('idOrdenPago', $IdOrdenPago);
                    })
                    ->orderByDesc('FechaCreacion')
                    ->first();
                if (!$ordenSrv) {
                    throw new \Exception("No existe una orden con el numero ingresado", 1);
                }
                if ($ordenSrv->servicioPago->idComprobantePago && !$ordenSrv->PorPagar) {
                    $comprobante = $ordenSrv->servicioPago->comprobantePago;
                    throw new \Exception("La orden tienen un comprobante activo ($comprobante->ComprobanteFMT)", 1);
                }
                //FactOrdenServicioPagosModificar
                $srvPago = $ordenSrv->servicioPago;
                $srvPago->idComprobantePago = $comprobante->IdComprobantePago;
                $srvPago->IdEstadoFacturacion = 4;
                $srvPago->save();
                //FactOrdenServicioModificar
                $ordenSrv->IdEstadoFacturacion = 4;
                $ordenSrv->save();
                $factControl->save();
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
                $datoAdicional->IdOrdenPago = $ordenSrvPago->idOrdenPago;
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
            }
            //CajaComprobanteDetallesAgregar
            $comprobante->detallesPago()->saveMany($billDetalles);
            if ($sendApiFact) {
                $job = new ComprobantePagoJob($comprobante->IdComprobantePago);
                dispatch($job);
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

    private function storeDetailsFarm(array $detalles, $movNumero, $currentDateAlter, $documentoNumero = null)
    {
        $itemNumber = 1;
        foreach ($detalles as $key => $detalle) {
            //farmMovimientoDetalleAgregar
            $saldos = $detalle['DBSaldos'];
            $stock_total = $saldos->sum('Cantidad');
            $CantPendiente = (int)$detalle['Cantidad'];
            if ($stock_total < $CantPendiente) {
                throw ValidationException::withMessages(["detalles.{$key}.Cantidad" => "Cantidad insuficiente en el lote: {$detalle['Lote']} | Stock: {$stock_total}"]);
            }
            $cantOriginal = $CantPendiente;
            $saldos = $saldos->where("Cantidad", ">", 0);
            foreach ($saldos as $saldo) {
                $fechaVenc = $saldo->FechaVencimiento->format('d-m-Y H:i:s');
                //farmMovimientoVentasDetalleAgregar
                $farmMovVtaDet = new FarmMovimientoVentaDetalle();
                $farmMovVtaDet->MovNumero           = $movNumero;
                $farmMovVtaDet->MovTipo             = 'S';
                $farmMovVtaDet->idProducto          = $detalle['IdProducto'];
                $farmMovVtaDet->Lote                = $saldo->Lote;
                $farmMovVtaDet->FechaVencimiento    = $fechaVenc;
                $farmMovVtaDet->RegistroSanitario   = $saldo->RegistroSanitario ?? RegistroSanitario::SIN_REGISTRO;
                $farmMovVtaDet->Precio              = $saldo->Precio;
                // $farmMovVtaDet->precio = $detalle['Precio'];
                // $farmMovVtaDet->cantidad = $cantOriginal;
                // $farmMovVtaDet->total = $detalle['Total'];
                // $farmMovVtaDet->save();

                // dd($saldo, $fechaVenc);
                $farmMovDet = new FarmMovimientoDetalle();
                $farmMovDet->MovNumero              = $movNumero;
                $farmMovDet->MovTipo                = 'S';
                $farmMovDet->idProducto             = $detalle['IdProducto'];
                $farmMovDet->Precio                 = $saldo->Precio;
                $farmMovDet->PrecioSaldo            = $saldo->Precio;
                $farmMovDet->Lote                   = $saldo->Lote;
                $farmMovDet->FechaVencimiento       = $fechaVenc;
                $farmMovDet->IdTipoSalidaBienInsumo = $saldo->IdTipoSalidaBienInsumo;
                $farmMovDet->Item                   = $itemNumber;
                $farmMovDet->RegistroSanitario      = $saldo->RegistroSanitario ?? RegistroSanitario::SIN_REGISTRO;
                $farmMovDet->DocumentoNumero        = $documentoNumero;
                $itemNumber++;
                if ($saldo->Cantidad >= $CantPendiente) {
                    //FarmActualizaSaldosPorProducto
                    Saldo::actualizaSaldosPorProducto(
                        'S',
                        $saldo->idAlmacen,
                        $saldo->idProducto,
                        $saldo->Lote,
                        $fechaVenc,
                        $CantPendiente,
                        $saldo->Precio,
                        $saldo->IdTipoSalidaBienInsumo,
                        $farmMovDet->RegistroSanitario
                    );
                    Saldo::actualizaSaldosMensual(
                        'S',
                        $saldo->idAlmacen,
                        $saldo->idProducto,
                        $CantPendiente,
                        $currentDateAlter,
                        $saldo->Lote,
                        $fechaVenc,
                        $saldo->Precio,
                        $saldo->IdTipoSalidaBienInsumo
                    );

                    $farmMovDet->Cantidad         = $CantPendiente;
                    $farmMovDet->Total            = $CantPendiente * $saldo->Precio;
                    $farmMovDet->save();

                    $farmMovVtaDet->cantidad = $farmMovDet->Cantidad;
                    $farmMovVtaDet->total = $farmMovDet->Total;
                    $farmMovVtaDet->save();
                    break;
                } else {
                    //FarmActualizaSaldosPorProducto
                    $cantidadActual = $saldo->Cantidad;
                    $CantPendiente -= $cantidadActual;
                    $saldo->Cantidad = 0;

                    Saldo::actualizaSaldosPorProducto(
                        'S',
                        $saldo->idAlmacen,
                        $saldo->idProducto,
                        $saldo->Lote,
                        $fechaVenc,
                        $cantidadActual,
                        $saldo->Precio,
                        $saldo->IdTipoSalidaBienInsumo,
                        $farmMovDet->RegistroSanitario
                    );
                    Saldo::actualizaSaldosMensual(
                        'S',
                        $saldo->idAlmacen,
                        $saldo->idProducto,
                        $cantidadActual,
                        $currentDateAlter,
                        $saldo->Lote,
                        $fechaVenc,
                        $saldo->Precio,
                        $saldo->IdTipoSalidaBienInsumo
                    );

                    //$saldo->save();

                    $farmMovDet->Cantidad         = (int)$cantidadActual;
                    $farmMovDet->Total            = $cantidadActual * $saldo->Precio;
                    $farmMovDet->save();

                    $farmMovVtaDet->cantidad = $farmMovDet->Cantidad;
                    $farmMovVtaDet->total = $farmMovDet->Total;
                    $farmMovVtaDet->save();
                }
            }
        }
    }

    private function buildBillDetails(array $detalles, $tipo): Collection
    {
        $news = collect([]);
        $IdUser = auth()->user()->IdEmpleado;
        foreach ($detalles as $row) {
            $Cantidad = (int)$row['Cantidad'];
            $PrecioUnit = (float)$row['PrecioUnitario'];
            $SubTotal = $Cantidad * $PrecioUnit;
            $new = new ComprobanteDetalle();
            $new->Tipo = $tipo;
            $new->IdProducto = $row['IdProducto'];
            $new->Cantidad = $Cantidad;
            $new->PrecioUnitario = $PrecioUnit;
            $new->SubTotal = $SubTotal;
            $new->Descuento = 0;
            $new->Total = $SubTotal;
            $new->IdUsuarioCreacion = $IdUser;
            $new->IdTipoFinanciamiento = $row['IdTipoFinanciamiento'];
            $news->push($new);
        }
        return $news;
    }

    private function buildFarmBillDetails(array $detalles, $tipo): Collection
    {
        $news = collect([]);
        $IdUser = auth()->user()->IdEmpleado;
        foreach ($detalles as $row) {
            $saldos = $row['DBSaldos'];
            $stock_total = $saldos->sum('Cantidad');

            if ($stock_total < $row['Cantidad']) throw new \Exception("No hay suficiente stock del producto {$row['Codigo']}, stock actual {$stock_total}");

            $CantPendiente = (int)$row['Cantidad'];
            $saldos = $saldos->where("Cantidad", ">", 0);
            foreach ($saldos as $saldo) {
                $fechaVenc = $saldo->FechaVencimiento->format('d-m-Y H:i:s');
                $PrecioUnit = $saldo->Precio;

                $new = new ComprobanteDetalle();
                $new->Tipo = $tipo;
                $new->IdProducto = $row['IdProducto'];
                $new->Descuento = 0;
                $new->IdUsuarioCreacion = $IdUser;
                $new->IdTipoFinanciamiento = $row['IdTipoFinanciamiento'];
                $new->FechaVencimiento = $fechaVenc;
                $new->PrecioUnitario = $PrecioUnit;
                $new->Lote = $saldo->Lote;
                $new->RegistroSanitario = $saldo->RegistroSanitario ?? 'S/R';

                if ($saldo->Cantidad >= $CantPendiente) {
                    $Cantidad = $CantPendiente;
                    $SubTotal = $Cantidad * $PrecioUnit;

                    $new->Cantidad = $Cantidad;
                    $new->SubTotal = $SubTotal;
                    $new->Total = $SubTotal;
                    $news->push($new);
                    break;
                } else {
                    $CantPendiente -= $saldo->Cantidad;
                    $SubTotal = $saldo->Cantidad * $PrecioUnit;
                    //
                    $new->Cantidad = $saldo->Cantidad;
                    $new->SubTotal = $SubTotal;
                    $new->Total = $SubTotal;
                    $news->push($new);
                }
            }
        }
        return $news;
    }
}
