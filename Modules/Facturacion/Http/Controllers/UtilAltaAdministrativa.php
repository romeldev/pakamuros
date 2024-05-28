<?php

namespace Modules\Facturacion\Http\Controllers;

use App\Models\Parametros;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\Parametro;
use App\SIGH\Models\Facturacion\PuntoCarga;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Facturacion\Models\FacturacionCuentaAtencion;
use Modules\Facturacion\Models\FacturacionCuentaAtencionPto;


class UtilAltaAdministrativa extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */

    public function actualizarPuntosCarga($cuenta){
        $atencion = Atencion::with(['tipoFinanciamiento'])->where('IdCuentaAtencion',$cuenta)->first();
        $generaPago = $atencion->tipoFinanciamiento->GeneraPago;
        $tipoFinanciamiento = $atencion->IdFormaPago;

        if($generaPago == 1){
            $factServicios = $this->facturacionServicioPagosPorCuentaTodos($cuenta);
            $this->ptosActualizar($cuenta,$factServicios,'S','SERVICIO',$tipoFinanciamiento);
            $factBienes = $this->facturacionBienesPagosSeleccionarPorCuentaTodosOconexion($cuenta);
            $this->ptosActualizar($cuenta,$factBienes,'S','FARMACIA',$tipoFinanciamiento);
        }else {
            $factServicios = $this->facturacionServicioFinanciamientosConsultarXIdCuentaAtencion($cuenta); 
            $this->ptosActualizar($cuenta,$factServicios,'S','SERVICIO',$tipoFinanciamiento);
            $factBienes = $this->facturacionfarmMovimientoVentasConsultarXIdCuentaAtencion($cuenta);
            $this->ptosActualizar($cuenta,$factBienes,'F','FARMACIA',$tipoFinanciamiento);
        }
        $factCaja = $this->facturacionCajaComprobantesPagoConsultarXIdCuentaAtencion($cuenta);
        $this->facturacionCuentasAtencionComprobantesPtosActualizar($factCaja);
        $this->facturacionCuentasAtencionActualizaImportes($cuenta,$generaPago); 

    }


    public function camasActualizarXIdPaciente($cuenta){
        $atencion = Atencion::where('IdCuentaAtencion',$cuenta)->first();
        $cama = Cama::where('IdPaciente', $atencion->IdPaciente)->first();
        if ($cama) {
            $cama->IdPaciente   = null;
            $cama->IdEstadoCama = 1;
            $cama->save();
        }

    }

    public function facturacionCuentasAtencionPtosEliminarXcuenta($cuenta){
        $parametro = Parametros::findOrFail(1);
        $parametro->ValorInt = $cuenta;
        $parametro->save();

        FacturacionCuentaAtencionPto::where('idCuentaAtencion',$cuenta)->delete();

    }

    public function facturacionServicioPagosPorCuentaTodos($cuenta){ // Particular
        return  DB::connection('sigh')->select('EXEC FacturacionServicioPagosPorCuentaTodos ?', array($cuenta));
    }

    public function facturacionServicioFinanciamientosConsultarXIdCuentaAtencion($cuenta){ //NO GENERA PAGP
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
        //return  DB::connection('sigh')->select('EXEC FacturacionServicioFinanciamientosConsultarXIdCuentaAtencion ?', array($cuenta));
    }

    public function ptosActualizar($cuenta, $data, $tipo, $filtro, $tipoFinanciamiento){

        $puntoCarga = [];
        if ($tipo == 'F') {
            $total = 0;
            foreach ($data as $data) {
                if ($data->TotalFinanciado > 0 && $data->IdTipoFinanciamiento == $tipoFinanciamiento) {
                    $total += $data->TotalFinanciado;
                }                   
            }
            $puntoCarga[PuntoCarga::FARMACIA] = $total;
        }else{
            foreach ($data as  $data) {

                if($filtro == 'SERVICIO'){
                    $IdEstadoFacturacion = isset($data->IdEstadoFacturacion) ? $data->IdEstadoFacturacion : $data->idEstadoFacturacion; 
                    if(!in_array($IdEstadoFacturacion,[1,4])) continue;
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
            
            FacturacionCuentaAtencionPto::create([
                'idCuentaAtencion'      => $cuenta,
                'idPuntoCarga'          => $idpuntocarga,
                'TotalConsumos'         => floatval($total),
                'TotalPagos'            => 0.00,
                'TotalPagosReembolso'   => 0.00,
            ]);

        }

    }

    public function facturacionfarmMovimientoVentasConsultarXIdCuentaAtencion($cuenta){
        return  DB::connection('sigh')->select('EXEC FacturacionfarmMovimientoVentasConsultarXIdCuentaAtencion ?', array($cuenta));
    }


    public function facturacionBienesPagosSeleccionarPorCuentaTodosOconexion($cuenta){
        return  DB::connection('sigh')->select('EXEC FacturacionBienesPagosSeleccionarPorCuentaTodosOconexion ?', array($cuenta));
    }


    public function facturacionCajaComprobantesPagoConsultarXIdCuentaAtencion($cuenta){

        return CajaComprobantePago::where('IdCuentaAtencion',$cuenta)
                                    ->get();
    }

    public function facturacionCuentasAtencionComprobantesPtosActualizar($comprobantes){

        foreach ($comprobantes as $comprobante) {
            if($comprobante->IdTipoOrden == 1){ // orden servicio
                if($comprobante->IdEstadoComprobante != 4) continue;
                $resultados = DB::connection('sigh')->select('EXEC FacturacionServiciosPagosSeleccionarPorIdComprobantePago ?', array($comprobante->IdComprobantePago));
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
            }else{
                $punto = FacturacionCuentaAtencionPto::where('idCuentaAtencion',$comprobante->IdCuentaAtencion)
                                                        ->where('idPuntoCarga',5)->first();

                $punto->TotalPagos =  floatval($punto->TotalPagos) + floatval($comprobante->Total);
                $punto->save();

            }
            
        }

    }

    public function facturacionCuentasAtencionActualizaImportes($cuenta, $generaPago){
        $data = FacturacionCuentaAtencionPto::where('idCuentaAtencion',$cuenta)
                                                ->get();
        $consumo   = $data->sum('TotalConsumos');
        $pagado      = $data->sum('TotalPagos');

        $facturacion = FacturacionCuentaAtencion::find($cuenta);
        if($generaPago == 1 ){
            $facturacion->TotalPagado   = $pagado;
            $facturacion->TotalPorPagar = $consumo;
        }else{
            $facturacion->TotalAsegurado = $consumo;
            $facturacion->TotalPorPagar = $consumo;// - $pagado;
        }
        //$facturacion->TotalPorPagar = $consumo - $pagado;
        $facturacion->save();
        
    }


}
