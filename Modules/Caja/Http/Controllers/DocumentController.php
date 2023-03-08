<?php

namespace Modules\Caja\Http\Controllers;

use App\Http\Controllers\Facturacion\IntegracionFacturacionController;
use App\Http\Controllers\Facturacion\IntegracionFacturacionFarmaciaController;
use App\Models\Facturacion\FarmMovimiento;
use App\Models\Facturacion\HGJFacturacionElectronicaControl;
use App\SIGH\Models\Caja\ComprobantePago;
use Carbon\Carbon;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Caja\Http\Requests\ComprobanteStoreRequest;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Caja\Models\CajaDevoluciones;
use Modules\Caja\Models\FactOrdenBien;
use Modules\Caja\Models\FarmPreVenta;
use Modules\Farmacia\Models\SaldoDetallado;
use Modules\Farmacia\Models\TipoDocumento;

class DocumentController extends Controller
{
    public function registrarNotaCredito(Request $request)
    {

        $idCajero           = auth()->user()->IdEmpleado;
        $idGestionCaja      = $request->IdGestionCaja;
        $idComprobantePago  = $request->IdComprobantePago;
        $idTipoNota         = $request->IdTipoNota;
        $motivoNota         = $request->motivoNota;

        try {
            $objComprobante = CajaComprobantePago::find($idComprobantePago);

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
                $objComprobante = CajaComprobantePago::find($idComprobantePago);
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

                return response()->json($factAnulacionControl);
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
        $serie = explode(",", $request->NroSerie);
        $nrocomprobante = $request->NroComprobante;
        $comprobante = ComprobantePago::whereSeries($serie)->WhereNroDocumento($nrocomprobante)->first();
        if ($comprobante) {
            return response()->json(['message' => 'EL COMPROBANTE YA EXISTE'], 500);
        }
        $currentDate = Carbon::now()->format('Y-m-d H:i:s');
        $idEmpleado = auth()->user()->IdEmpleado;
        $idPreventa = $request->IdPreventa;
        $request->merge([
            'IdCajero' => $idEmpleado,
            'NroDocumento' => $nrocomprobante,
            'FechaCobranza' => $currentDate
        ]);
        DB::beginTransaction();
        try {
            $comprobante = new ComprobantePago($request->all());
            //FARMACIA
            if ($request->idFarmacia) {
                $query = FactOrdenBien::query();
                $ordenFarm = $query->with('paciente', 'puntoCarga')->pendientePago()
                    ->where('idPreventa', $idPreventa)
                    ->orderByDesc('FechaCreacion')->first();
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
                $farMov->DocumentoNumero    = $request->NroSerie . "-" . $nrocomprobante;
                $farMov->Total              = $request->Total;
                $farMov->idUsuario          = $ordenFarm->idUsuario;
                $farMov->fechaCreacion      = $currentDate;
                $farMov->idEstadoMovimiento = 1;
                $farMov->save();
                /* DETALLES */
                foreach ($request->detalles as $detalle) {
                    //farmDevuelveSaldosConLotesSegunAlmacen
                    $saldo = SaldoDetallado::whereProducto($detalle['IdProducto'])->whereAlmacen($request->idFarmacia)
                        ->WhereHasSaldo()->get();
                    //dd($saldo->toArray());
                }
                //farmPreVentaModificar
                $farmPreventa = FarmPreVenta::find($idPreventa);
                $farmPreventa->idEstadoPreVenta = 2;

                dd($numDoc, $farmPreventa->toArray());
            } else {
            }
            dd($comprobante, $request->all());
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
        DB::commit();
    }
}
