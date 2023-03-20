<?php

namespace Modules\Caja\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Facturacion\IntegracionFacturacionController;
use App\Http\Controllers\Facturacion\IntegracionFacturacionFarmaciaController;
use App\Models\Auditoria;
use Modules\Caja\Models\Caja;
use Modules\Caja\Models\CajaComprobantePago;
use App\Models\Facturacion\HGJFacturacionElectronicaControl;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Caja\Http\Requests\AperturaRequest;
use Modules\Caja\Http\Resources\ComprobanteDocResource;
use Modules\Caja\Http\Resources\GestionResource;
use Modules\Caja\Models\CajaDevoluciones;
use Modules\Caja\Models\CajaGestion;

class CajaController extends Controller
{
    public function getCajaAperturada(Request $request)
    {
        try {
            $idCajero         = $request->IdEmpleado;
            $cajaGestion      = CajaGestion::where('IdCajero', $idCajero)->where('EstadoLote', 'A')->orderBy('FechaApertura', 'desc')->first();
            if ($cajaGestion) {
                $caja             = Caja::find($cajaGestion->IdCaja);
                $cajaGestion->Descripcion = $caja->Descripcion;
                return ['status' => 200, 'message' => 'OK', 'resultado' => $cajaGestion];
            } else {
                throw new \Exception("No cuenta con una caja aperturada en este momento.");
            }
        } catch (\Exception $e) {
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
            $comprobante = new ComprobanteDocResource($comprobante);

            if ($comprobante) {
                if ($comprobante->IdEstadoComprobante == 4) {
                    $comprobante->append('urlEmisionFactControl');
                    return ['status' => 200, 'message' => "OK", 'resultado' => $comprobante];
                } else {
                    $factControl = $comprobante->facturacionElectronicaAnulada;
                    if ($factControl && $factControl->respuesta) {
                        $respuesta = $factControl->respuesta;
                        // Agregar URL del sitio web
                        $configuracion      = app('config')->get('facturacion');
                        $respuesta->url = $configuracion['url'];
                        return response()->json(['data' => ['respuesta' => $comprobante], 'status' => 500, 'message' => "El comprobante ya ha sido anulado/devuelto."]);
                    }
                    throw new \Exception("El comprobante ya ha sido anulado/devuelto.");
                }
            } else {
                throw new \Exception("No se ha encontrado el comprobante");
            }
        } catch (\Exception $e) {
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
                $cajaDevolucion->fechaDevolucion = Carbon::now()->format('d-m-Y H:i:s');
                $cajaDevolucion->motivo = $motivoNota;
                $cajaDevolucion->IdGestionCaja = $idGestionCaja;
                $cajaDevolucion->IdEstadoComprobante = $objComprobante->IdEstadoComprobante;
                $cajaDevolucion->notaCreditoNumero = $respuesta->data->number;
                $cajaDevolucion->external_id = $respuesta->data->external_id;
                $cajaDevolucion->save();

                $factEmisionControl = HGJFacturacionElectronicaControl::where('idComprobantePago', $idComprobantePago)->first();
                $factAnulacionControl = $factEmisionControl->replicate();
                $factAnulacionControl->tipo_operacion = 2;
                $factAnulacionControl->fecha = Carbon::now()->format('d-m-Y H:i:s');
                $factAnulacionControl->respuesta = json_encode($respuesta);
                $factAnulacionControl->save();
                //refresh
                $objComprobante->fresh();
                $comprobante = new ComprobanteDocResource($objComprobante);

                return ['status' => 200, 'message' => "Nota de crédito generada satisfactoriamente", 'resultado' => $comprobante];
            } else {
                $mensaje = $respuesta->message ?? '';
                throw new \Exception("Ha ocurrido un error al momento de generar la nota de crédito. Contactar con el área de Informática. Error: $mensaje");
            }
        } catch (\Exception $e) {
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

    public function aperturarCaja(AperturaRequest $request)
    {
        $cajaId = $request->caja_id;
        $closeAnothers = $request->close_anothers;
        $cajeroId = auth()->user()->IdEmpleado;
        $turnoId = $request->turno_id;
        $currentDate = Carbon::now();
        //BUSCAR APERTURAS EN LA CAJA
        $aperturado = CajaGestion::with(['caja', 'cajero'])->where('IdCaja', $cajaId)
            ->whereNull('FechaCierre')
            ->orderBy('IdGestionCaja', 'desc')
            ->first();
        if ($aperturado) {
            $fechaApertura = Carbon::parse($aperturado->FechaApertura);
            $fechaCierre = $currentDate;
            //VERIFICA SI LA FECHA DE APERTURA ES DIFERENTE A HOY
            if ($fechaApertura->format('Y-m-d') != $currentDate->format('Y-m-d')) {
                //BUSCA EL ULTIMO COMPROBANTE EMITIDO EN ESA GESTION
                $ultimoComprobante = CajaComprobantePago::where('IdGestionCaja', $aperturado->IdGestionCaja)
                    ->orderBy('IdComprobantePago', 'desc')
                    ->first();
                if ($ultimoComprobante) {
                    $fechaCierre = Carbon::parse($ultimoComprobante->fechaEmision);
                }
                $aperturado->FechaCierre = $fechaCierre->format('d-m-Y H:i:s');
                $aperturado->EstadoLote = 'C';
                $aperturado->save();
            } else {
                //VERIFICO SI CONFIRMA CERRAR OTRAS APERTURAS
                if ($closeAnothers) {
                    $aperturado->FechaCierre = $fechaCierre->format('d-m-Y H:i:s');
                    $aperturado->EstadoLote = 'C';
                    $aperturado->save();
                } else {
                    $msg = "La caja " . $aperturado->caja->Nombre . " ya se encuentra aperturada por " . $aperturado->cajero->FullName;
                    return response()->json(['errors' => 'ERRORCAJA001', 'message' => $msg], 422);
                }
            }
        }
        $newApertura = new CajaGestion();
        $newApertura->FechaApertura = $currentDate->format('d-m-Y H:i:s');
        $newApertura->EstadoLote = 'A';
        $newApertura->IdCaja = $cajaId;
        $newApertura->IdCajero = $cajeroId;
        $newApertura->IdTurno = $turnoId;
        $newApertura->save();
        Auditoria::RegistrarVSIGH('CajaGestion',  $newApertura->IdGestionCaja);
        return response()->json(new GestionResource($newApertura));
    }

    public function cerrarCaja()
    {
        $cajeroId = auth()->user()->IdEmpleado;
        $currentDate = Carbon::now();
        $aperturado = CajaGestion::with('comprobantesVigentes')->where('IdCajero', $cajeroId)
            ->whereNull('FechaCierre')
            ->orderBy('IdGestionCaja', 'desc')
            ->first();
        if (!$aperturado) {
            return response()->json(['errors' => 'ERRORCAJA002', 'message' => 'No se encuentra aperturada ninguna caja'], 422);
        }
        $comprobantesVigentes = $aperturado->comprobantesVigentes;
        $totalCobrado = 0;
        foreach ($comprobantesVigentes as $comprobante) {
            $totalCobrado += $comprobante->total;
        }
        $aperturado->FechaCierre = $currentDate->format('d-m-Y H:i:s');
        $aperturado->EstadoLote = 'C';
        $aperturado->TotalCobrado = $totalCobrado;
        $aperturado->save();
        Auditoria::RegistrarVSIGH('CajaGestion',  $aperturado->IdGestionCaja, $cajeroId, 'M', );
        return response()->json("Caja cerrada satisfactoriamente");
    }
}
