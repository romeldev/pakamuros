<?php

namespace Modules\Facturacion\Http\Controllers;

use App\Models\Parametros;
use App\Services\Procedure;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\Parametro;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Facturacion\Models\EstadoFacturacion;
use Modules\Facturacion\Models\FacturacionCuentaAtencion;
use Modules\Facturacion\Models\FacturacionCuentaAtencionPto;
use Modules\Facturacion\Models\PuntoCarga;

class UtilAltaAdministrativa extends Controller
{

    public static function actualizarPuntosCarga($cuenta){
        $atencion = Atencion::with(['tipoFinanciamiento'])->where('IdCuentaAtencion',$cuenta)->first();
        $tipoFinanciamiento = $atencion->tipoFinanciamiento;

        if($tipoFinanciamiento->GeneraPago == 1){
            $factServicios = Procedure::FacturacionServicioPagosPorCuentaTodos($cuenta);
            self::ptosActualizar($cuenta,$factServicios,'SERVICIO',$tipoFinanciamiento);
            $factBienes = Procedure::FacturacionBienesPagosSeleccionarPorCuentaTodosOconexion($cuenta);
            self::ptosActualizar($cuenta,$factBienes,'FARMACIA',$tipoFinanciamiento);

        }else {
            $factServicios = self::facturacionServicioFinanciamientosConsultarXIdCuentaAtencion($cuenta); 
            self::ptosActualizar($cuenta,$factServicios,'SERVICIO',$tipoFinanciamiento);
            $factBienes = Procedure::FacturacionfarmMovimientoVentasConsultarXIdCuentaAtencion($cuenta);
            self::ptosActualizar($cuenta,$factBienes,'FARMACIA',$tipoFinanciamiento);

        }

        $factCaja = Procedure::FacturacionCajaComprobantesPagoConsultarXIdCuentaAtencion($cuenta);
        self::facturacionCuentasAtencionComprobantesPtosActualizar($factCaja);
        self::facturacionCuentasAtencionActualizaImportes($cuenta,$tipoFinanciamiento->GeneraPago); 

    }


    public static function camasActualizarXIdPaciente($cuenta){
        $atencion = Atencion::where('IdCuentaAtencion',$cuenta)->first();
        $cama = Cama::where('IdPaciente', $atencion->IdPaciente)->first();
        if ($cama) {
            $cama->IdPaciente   = null;
            $cama->IdEstadoCama = Cama::ESTADO_DISPONIBLE;
            $cama->save();
        }

    }

    public static function facturacionCuentasAtencionPtosEliminarXcuenta($cuenta){
        $parametro = Parametros::findOrFail(1);
        $parametro->ValorInt = $cuenta;
        $parametro->save();
        FacturacionCuentaAtencionPto::where('idCuentaAtencion',$cuenta)->delete();

    }

    public static function facturacionServicioFinanciamientosConsultarXIdCuentaAtencion($cuenta){
        $qry = "SELECT  dbo.FactOrdenServicio.IdCuentaAtencion, 
                        dbo.FacturacionServicioFinanciamientos.*, 
                        dbo.FactOrdenServicio.idEstadoFacturacion,
				        dbo.FactOrdenServicio.idPuntoCarga,
                        dbo.FacturacionServicioFinanciamientos.totalFinanciado as TotalPorPagar
            FROM         dbo.FacturacionServicioFinanciamientos 
            LEFT OUTER JOIN dbo.FactOrdenServicio ON dbo.FacturacionServicioFinanciamientos.idOrden = dbo.FactOrdenServicio.IdOrden
            LEFT JOIN dbo.FactCatalogoServicios ON dbo.FactCatalogoServicios.IdProducto = FacturacionServicioFinanciamientos.idProducto
            WHERE    dbo.FactOrdenServicio.idCuentaAtencion= ? AND dbo.FactCatalogoServicios.NoCubreSIS IN (0,1)";
        return DB::connection('sigh')->select($qry,[$cuenta]);
    }

    public static function ptosActualizar($cuenta, $data, $filtro, $tipoFinanciamiento){

        $puntoCarga = [];
        if ($tipoFinanciamiento->GeneraPago != 1  && $filtro == 'FARMACIA') {
            $total = 0;
            foreach ($data as $data) {
                if ($data->TotalFinanciado > 0 && $data->IdTipoFinanciamiento == $tipoFinanciamiento->IdTipoFinanciamiento) {
                    $total += $data->TotalFinanciado;
                }                   
            }
            $puntoCarga[PuntoCarga::FARMACIA] = $total;
        }
        else{
            foreach ($data as  $data) {

                if($filtro == 'SERVICIO'){
                    $IdEstadoFacturacion = isset($data->IdEstadoFacturacion) ? $data->IdEstadoFacturacion : $data->idEstadoFacturacion; 
                    if(!in_array($IdEstadoFacturacion,[EstadoFacturacion::ATENDIDO, EstadoFacturacion::PAGADO])) continue;
                    $parametro245 = Parametro::find(245);
                    if($data->TotalPorPagar <= 0 /* && $data->idProducto == intval($parametro245->ValorTexto)*/ ) continue;
                }
                
                if($filtro == 'FARMACIA' && $data->idEstadoMovimiento != 1) continue; // otro filtro
                $idPuntoCarga   = isset($data->idPuntoCarga) ? $data->idPuntoCarga : $data->IdPuntoCarga;
                $totalPagar     = isset($data->TotalPorPagar) ? $data->TotalPorPagar : $data->TotalFinanciado ;

                if(!isset($puntoCarga[$idPuntoCarga]))$puntoCarga[$idPuntoCarga]=0;
                $puntoCarga[$idPuntoCarga] += $totalPagar;
                
            }
        }
        
        foreach ($puntoCarga as $idpuntocarga => $total) {
            if($total > 0){
                FacturacionCuentaAtencionPto::create([
                    'idCuentaAtencion'      => $cuenta,
                    'idPuntoCarga'          => $idpuntocarga,
                    'TotalConsumos'         => floatval($total),
                    'TotalPagos'            => 0.00,
                    'TotalPagosReembolso'   => 0.00,
                ]);
            }
            

        }

    }

    public static function facturacionCuentasAtencionComprobantesPtosActualizar($comprobantes){

        foreach ($comprobantes as $comprobante) {

            if($comprobante->IdTipoOrden == 1){ // orden servicio
                if($comprobante->IdEstadoComprobante != 4) continue;
                //$resultados = DB::connection('sigh')->select('EXEC FacturacionServiciosPagosSeleccionarPorIdComprobantePago ?', array($comprobante->IdComprobantePago));
                $resultados = Procedure::FacturacionServiciosPagosSeleccionarPorIdComprobantePago($comprobante->IdComprobantePago);
                foreach ($resultados as $result) {
                    $punto = FacturacionCuentaAtencionPto::where('idCuentaAtencion',$result->IdCuentaAtencion)
                                                            ->where('idPuntoCarga',$result->IdPuntoCarga)
                                                            ->first();
                    if($punto){
                        $punto->TotalPagos =  floatval($punto->TotalPagos) + floatval($result->Total);
                        $punto->save();
                    }else{
                        FacturacionCuentaAtencionPto::create([
                            'idCuentaAtencion' => $result->IdCuentaAtencion,
                            'idPuntoCarga'      => $result->IdPuntoCarga,
                            'TotalPagos'        => floatval($result->Total)
                        ]);
                    }
                }
            }
            else{
                $punto = FacturacionCuentaAtencionPto::where('idCuentaAtencion',$comprobante->IdCuentaAtencion)
                                                        ->where('idPuntoCarga',PuntoCarga::FARMACIA)->first();

                $punto->TotalPagos =  floatval($punto->TotalPagos) + floatval($comprobante->Total);
                $punto->save();
            }
            
        }

    }

    public static function facturacionCuentasAtencionActualizaImportes($cuenta, $generaPago){
        $data = FacturacionCuentaAtencionPto::where('idCuentaAtencion',$cuenta)
                                                ->get();
        $consumo   = $data->sum('TotalConsumos');
        $pagado      = $data->sum('TotalPagos');

        $facturacion = FacturacionCuentaAtencion::find($cuenta);
        
        if($generaPago == 1 ){
            $facturacion->TotalPagado   = $pagado;
            $facturacion->TotalPorPagar = $consumo;
            $facturacion->TotalAsegurado = 0;
        }else{
            $facturacion->TotalAsegurado = $consumo;
            $facturacion->TotalPorPagar = $consumo;
        }

        $facturacion->save();
        
    }


}
