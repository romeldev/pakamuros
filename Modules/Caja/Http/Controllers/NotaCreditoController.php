<?php

namespace Modules\Caja\Http\Controllers;

use App\Classes\MPDFClass;
use App\Models\Facturacion\HGJFacturacionElectronicaControl;
use Carbon\Carbon;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Caja\Http\Requests\NotaCreditoRequest;
use Modules\Caja\Http\Resources\ComprobanteDocResource;
use Modules\Caja\Jobs\NotaCreditoJob;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Caja\Models\CajaDevoluciones;
use Modules\Common\Models\Parametro;

class NotaCreditoController extends Controller
{
    public function store(NotaCreditoRequest $request)
    {
        $idCajero           = auth()->user()->IdEmpleado;
        $idGestionCaja      = $request->IdGestionCaja;
        $idComprobantePago  = $request->IdComprobantePago;
        $idTipoNota         = $request->IdTipoNota;
        $motivoNota         = $request->motivoNota;
        $objComprobante = CajaComprobantePago::find($idComprobantePago);
        $origen = $objComprobante->idFarmacia ? 'FARMACIA' : 'CAJA';
        $sendApiFact = Parametro::findKey('FACTURACION.ENVIO_AUTOMATICO') === 'S';

        DB::connection('sigh')->beginTransaction();
        try {
            // Crear serie de nota de crédito acorde a la serie del documento oficial
            $letraComprobante = substr($objComprobante->NroSerie, 0, 1);
            $nroComprobante = substr($objComprobante->NroSerie, -2);
            $serieNota = $letraComprobante . 'C' . $nroComprobante;
            $correlativo = CajaDevoluciones::where('Serie', $serieNota)->max('Correlativo') + 1;
            // dd($correlativo);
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
            $cajaDevolucion->notaCreditoNumero = $serieNota . '-' . $correlativo;
            $cajaDevolucion->Serie = $serieNota;
            $cajaDevolucion->Correlativo = $correlativo;
            $cajaDevolucion->save();
            if ($objComprobante->IdOrdenPago > 0) {
                $ordenSrvPago = $objComprobante->ordenSrvPago;
                if (isset($ordenSrvPago->idOrdenPago)) {
                    $ordenSrvPago->IdEstadoFacturacion = 3;
                    $ordenSrvPago->idComprobantePago = null;
                    $ordenSrvPago->save();
                    $ordenSrv = $ordenSrvPago->ordenSrv;
                    if (isset($ordenSrv->IdOrden)) {
                        $ordenSrv->IdEstadoFacturacion = 3;
                        $ordenSrv->save();
                    }
                }
            }

            //FACT CONTROL
            $control = new HGJFacturacionElectronicaControl();
            $control->IdDevolucion = $cajaDevolucion->idDevolucion;
            $control->id_tipo_comprobante = $objComprobante->IdTipoComprobante;
            $control->idComprobantePago = $idComprobantePago;
            $control->tipo_operacion = 2;
            $control->fecha = dateFormat(Carbon::now(), 'd-m-Y H:i:s');
            $control->origen = $origen;
            $control->save();
            DB::connection('sigh')->commit();
        } catch (\Throwable $th) {
            DB::connection('sigh')->rollBack();
            return response()->json($th->getMessage(), 500);
        }

        if ($sendApiFact) {
            $job = new NotaCreditoJob($cajaDevolucion->idDevolucion, $idTipoNota);
            dispatch($job);
        }

        $objComprobante->fresh();
        $objComprobante = new ComprobanteDocResource($objComprobante);
        return response()->json($objComprobante);
    }

    public function formato(CajaDevoluciones $devolucion, $format)
    {
        $devolucion->load([
            'Comprobante.DatoAdicional.FactIdenDoc',
            'Comprobante.Paciente',
            'Comprobante.Farmacia',
            'Comprobante.DetallesView',
            'Comprobante',
            'Usuario',
            'Gestion.Caja'
        ]);
        $data['document'] = $this;
        // dd($devolucion->Comprobante->DetallesView->toArray());
        $html = view("caja::pdf.notaCredito.ticket", compact('devolucion'))->render();
        // return $html;
        return MPDFClass::makeTicket($html, $format);
    }
}
