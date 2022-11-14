<?php

namespace App\Http\Controllers\Caja;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Facturacion\IntegracionFacturacionController;
use App\Http\Controllers\Facturacion\IntegracionFacturacionFarmaciaController;
use App\Jobs\NuevoComprobante;
use App\Models\Caja\CajaDevoluciones;
use App\Models\Caja\CajaGestion;
use App\Models\Facturacion\Caja;
use App\Models\Facturacion\CajaComprobantePago;
use App\Models\Facturacion\HGJFacturacionElectronicaControl;
use App\Models\Facturacion\Paciente;
use App\Models\Facturacion\Proveedor;
use Barryvdh\DomPDF\Facade as PDF;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mpdf\HTMLParserMode;
use Mpdf\Mpdf;

class CajaController extends Controller
{
    public function getCajaAperturada(Request $request)
    {
        try
        {
            $idCajero         = $request->IdEmpleado;
            $cajaGestion      = CajaGestion::where('IdCajero', $idCajero)->where('EstadoLote', 'A')->orderBy('FechaApertura', 'desc')->first();
            if($cajaGestion)
            {
                $caja             = Caja::find($cajaGestion->IdCaja);
                $cajaGestion->Descripcion = $caja->Descripcion;
                return ['status' => 200, 'message' => 'OK', 'resultado' => $cajaGestion];
            } else {
                throw new \Exception("No cuenta con una caja aperturada en este momento.");
            }
        }
        catch (\Exception $e)
        {
            return ['status' => 500, 'message' => $e->getMessage()];
        }

    }

    public function buscarComprobante(Request $request)
    {
        $configuracion      = app('config')->get('facturacion');
        try {
            $serie          = strtoupper($request->serie);
            $correlativo    = str_pad($request->correlativo, 6, "0", STR_PAD_LEFT);
            $comprobante    = CajaComprobantePago::where('NroSerie', $serie)->where(DB::raw("RTRIM(NroDocumento)"), $correlativo)->first();

            if($comprobante)
            {
                if($comprobante->IdEstadoComprobante == 4)
                {
                    $comprobante->append('urlEmisionFactControl');
                    return ['status' => 200, 'message' => "OK", 'resultado' => $comprobante];
                }
                else
                {
                    $factControl = $comprobante->facturacionElectronicaAnulada;
                    if ($factControl && $factControl->respuesta) {
                        $respuesta = json_decode($factControl->respuesta);
                        // Agregar URL del sitio web
                        $configuracion      = app('config')->get('facturacion');
                        $respuesta->url = $configuracion['url'];
                        return response()->json(['data'=>['respuesta'=>$respuesta] ,'status' => 500, 'message' => "El comprobante ya ha sido anulado/devuelto."]);
                    }
                    throw new \Exception("El comprobante ya ha sido anulado/devuelto.");
                }
            }
            else
            {
                throw new \Exception("No se ha encontrado el comprobante");
            }
        }
        catch (\Exception $e)
        {
            return ['status' => 500, 'message' => $e->getMessage()];
        }

    }

    public function registrarNotaCredito(Request $request)
    {

        $idCajero           = $request->IdEmpleado;
        $idGestionCaja      = $request->IdGestionCaja;
        $idComprobantePago  = $request->IdComprobantePago;
        $idTipoNota         = $request->IdTipoNota;
        $motivoNota         = $request->motivoNota;

        try
        {
            $objComprobante = CajaComprobantePago::find($idComprobantePago);

            if($objComprobante->idFarmacia)
            {
                $objetoFacturador = new IntegracionFacturacionFarmaciaController();
            }
            else
            {
                $objetoFacturador = new IntegracionFacturacionController();
            }

            $respuesta = $objetoFacturador->newCreditNote($idComprobantePago, $idTipoNota, $motivoNota, $idCajero, $idGestionCaja);
            $respuesta = json_decode($respuesta);

            if($respuesta->success)
            {
                // Agregar URL del sitio web
                $configuracion      = app('config')->get('facturacion');
                $respuesta->url = $configuracion['url'];

                // Realizar cambios sobre el comprobante
                $objComprobante = CajaComprobantePago::find($idComprobantePago);
                $objComprobante->IdEstadoComprobante = ($idTipoNota=='01')?9:6;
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

                return ['status' => 200, 'message' => "Nota de crédito generada satisfactoriamente", 'resultado' => $respuesta];
            }
            else
            {
                $mensaje = $respuesta->message ?? '';
                throw new \Exception("Ha ocurrido un error al momento de generar la nota de crédito. Contactar con el área de Informática. Error: $mensaje");
            }
        }
        catch (\Exception $e)
        {
            throw $e;
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }

    private function getCajeros()
    {
        $query = "select IdEmpleado, ApellidoPaterno, ApellidoMaterno, Nombres from SIGH.dbo.Empleados
                  where IdEmpleado in (select distinct IdCajero from CajaGestion)";
        $cajeros = DB::connection("sqlsrv_sigh")->select($query);
        foreach ($cajeros as $cajero) {
            $cajero->id = $cajero->IdEmpleado;
            $cajero->value = strtoupper($cajero->ApellidoPaterno . " " . $cajero->ApellidoMaterno . ", " . $cajero->Nombres);
        }
        return $cajeros;
    }
}
