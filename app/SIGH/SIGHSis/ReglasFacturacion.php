<?php

namespace App\SIGH\SIGHSis;

use App\Services\Procedure;
use App\SIGH\Models\Common\FactCatalogoServiciosHosp;
use App\SIGH\Models\Common\Parametro;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Facturacion\ServicioPago;
use Carbon\Carbon;

class ReglasFacturacion
{

    public static function FacturacionServicioPagosPorIdCuentaIdProducto($IdCuentaAtencion, $IdProducto)
    {
        $data = ServicioPago::with([
            'ordenServicioPago' => function($query) {
                return $query->with('ordenServicio')->where('idComprobantePago', '>', 0)
                ->where('IdEstadoFacturacion', 4);
            }
        ])
        ->whereHas('ordenServicioPago', function($query) {
            return $query->where('idComprobantePago', '>', 0)
                ->where('IdEstadoFacturacion', 4);
        })
        ->whereHas('ordenServicioPago.ordenServicio', function($query) use($IdCuentaAtencion) {
            return $query->where('IdCuentaAtencion', $IdCuentaAtencion);
        })
        ->where('idProducto', $IdProducto)
        ->get();

        $data = Procedure::FacturacionServicioPagosPorIdCuentaIdProducto($IdCuentaAtencion, $IdProducto);
        return $data;
    }

    public static function TiposFinanciamientoDevuelveComoSeTrabajaEnEstadoCuenta($lnIdtipoFinanciamiento)
    {
        $tipoFinanciamiento = TipoFinanciamiento::find($lnIdtipoFinanciamiento);
        return $tipoFinanciamiento->GeneraPago;
    }

    public static function TiposFinanciamientoGeneraReciboPago($lnIdtipoFinanciamiento)
    {
        $tipoFinanciamiento = TipoFinanciamiento::find($lnIdtipoFinanciamiento);
        if($tipoFinanciamiento->GeneraPago==1){
            return true;
        }else {
            return false;
        }
    }

    public static function ObtenerCodigoDeConsultaDeEmergencia()
    {
        $parametro = Parametro::firstWhere(['Tipo'=>'Facturacion', 'codigo'=> 'CONSULTA_EMERGENCIA']);
        return $parametro? $parametro->ValorInt: 0;
    }

    public static function CatalogoServiciosHospSeleccionarPorId($IdCatalogoServicio, $IdTipoFinanciamiento)
    {
        return FactCatalogoServiciosHosp::firstWhere([
            'IdProducto' => $IdCatalogoServicio,
            'IdTipoFinanciamiento' => $IdTipoFinanciamiento,
        ]);
    }

    public static function RetornaConsumoFarmaciaServiciosPorNroCuenta($nroCuenta, bool $aunNoTieneReembolso=null)
    {
        $pagosAdelantados = 0;
        $consumoServicio = 0;
        $consumoFarmacia = 0;
        // 'Consumo Servicios-Seguros
        $consumoServicio = self::RetornaConsumoPacienteServiciosConSeguroPorNroCuenta($nroCuenta, $aunNoTieneReembolso);
        // 'Consumo Farmacia-Seguros
        $consumoFarmacia = self::RetornaConsumoPacienteFarmaciaConSeguroPorNroCuenta($nroCuenta);
        // 'Pagos a cuenta
        $pagosAdelantados = self::RetornaImporteDePagosAdelantadosPorNroCuenta($nroCuenta);
        // dd( compact('consumoServicio', 'consumoFarmacia', 'pagosAdelantados'));
        return $consumoServicio + $consumoFarmacia - $pagosAdelantados;
    }

    public static function RetornaTotalPagosPendientesPorNroCuentaDEBB($nroCuenta)
    {
        $pagosAdelantados = 0;
        $consumoServicio = 0;
        $consumoFarmacia = 0;
        $pagosXdevoluciones = 0;
        // 'Consumo Servicios-Particular
        $consumoServicio = self::RetornaTotalPagosServiciosPendientesPorNroCuentaDEBB($nroCuenta);
        // 'Consumo Farmacia-Particular
        $consumoFarmacia = self::RetornaTotalPagosFarmaciaPendientesPorNroCuentaDEBB($nroCuenta);
        // 'Pagos a cuenta
        if( $consumoServicio > 0 || $consumoFarmacia > 0){
            $pagosAdelantados = self::RetornaImporteDePagosAdelantadosPorNroCuenta($nroCuenta);
            $pagosXdevoluciones = self::RetornaImporteDePagosXdevolucionesPorNroCuenta($nroCuenta);
        }else{
            $pagosAdelantados = 0;
            $pagosXdevoluciones = 0;
        }
        // dd(compact('pagosAdelantados', 'consumoServicio', 'consumoFarmacia', 'pagosXdevoluciones'));
        return $consumoServicio + $consumoFarmacia - $pagosAdelantados + $pagosXdevoluciones;
    }

    public static function RetornaTotalPagosServiciosPendientesPorNroCuentaDEBB($nroCuenta)
    {
        $items = Procedure::FacturacionServicioPagosPorCuenta($nroCuenta);
        $total = 0;

        $items = $items->where('EstadoFacOrdenServicio', '<>', 9);
        foreach($items as $item){
            if($item->ImporteExonerado > 0) {
                $total -= $item->ImporteExonerado;
            }
            $total += $item->TotalPorPagar;
        }
        return $total;
    }

    // NOTE: fata testear no data db
    public static function RetornaTotalPagosFarmaciaPendientesPorNroCuentaDEBB($nroCuenta)
    {
        $items = Procedure::FacturacionBienesPagosSeleccionarPorCuenta($nroCuenta);

        $items = $items->where('movNumero', '<>', null);

        $total = 0;

        foreach($items as $item){
            if($item->ImporteExonerado > 0) {
                $total -= $item->ImporteExonerado;
            }
            $total += $item->TotalPorPagar;
        }
        return $total;
    }

    // NOTE: fata testear no data db
    public static function RetornaImporteDePagosAdelantadosPorNroCuenta($nroCuenta)
    {
        $items = Procedure::CajaComprobantesPagoSeleccionarPagosACuentaPorIdCuenta($nroCuenta, parametro(245));
        $pagosAdelantados = 0;
        foreach($items as $item){
            $pagosAdelantados += $item->Total;
        }
        return $pagosAdelantados;
    }

    // NOTE: fata testear no data db
    public static function RetornaImporteDePagosXdevolucionesPorNroCuenta($nroCuenta)
    {
        $items = Procedure::CajaComprobantesPagoSeleccionarPagosACuentaPorIdCuenta($nroCuenta, parametro(265));
        $pagosAdelantados = 0;
        foreach($items as $item){
            $pagosAdelantados += $item->Total;
        }
        return $pagosAdelantados;
    }

    //OK
    public static function RetornaConsumoPacienteServiciosConSeguroPorNroCuenta($nroCuenta, $aunNoTieneReembolso=null)
    {
        $items = Procedure::ServicioFinanciamientosPorNroCuenta($nroCuenta);
        $total = 0;

        if(!$aunNoTieneReembolso){ //false
            $items = $items->whereNotIn('idEstadoFacturacionFinanciamiento', ['4', '9', '12']);
        }else{
            $items = $items->where("idEstadoFacturacionFinanciamiento9", '<>', '9');
        }
        foreach($items as $item)
        {
            $total += $item->TotalFinanciado;
        }
        return $total;
    }

    // NOTE: fata testear no data db
    public static function RetornaConsumoPacienteFarmaciaConSeguroPorNroCuenta($nroCuenta)
    {
        $items = Procedure::FarmaciaFinanciamientosPorNroCuenta($nroCuenta);
        $items = $items->where('idEstadoMovimiento', 1);
        $total = 0;
        foreach($items as $item)
        {
            $total += $item->TotalFinanciado;
        }
        return $total;
    }

    public static function DevuelveDeudaPacienteDeAntencionesAnteriores($IdPaciente, $IdCuentaActual)
    {
        $atenciones = Procedure::AtencionesXidPaciente($IdPaciente);
        $atencionesFallecido = $atenciones->where('idCondicionAlta', 4);
        // $atencionesFallecido = $atenciones;

        $cuentas = Procedure::FacturacionCuentasAtencionSeleccionarPorIdPaciente($IdPaciente);

        $deudas = [];
        $deudasText = null;
        $messages = [];

        if( $cuentas->count() ){
            foreach($cuentas as $cuenta){
                if($cuenta->IdEstado!=4 && $cuenta->IdEstado!=9 && $cuenta->IdCuentaAtencion!=$IdCuentaActual && $cuenta->GeneraPago==1) {
                    $totalPorPagar = $cuenta->TotalPorPagar - ($cuenta->TotalPagado + $cuenta->TotalExonerado);
                    if($totalPorPagar != 0){
                        $deudas[] = [
                            'cuenta' => $cuenta->IdCuentaAtencion,
                            'monto' => number_format($totalPorPagar, 2),
                        ];
                    }
                }
            }
        }

        if( count($deudas) ){
            $deudasText = 'Ctas: '.collect($deudas)->map( function($deuda){
                return $deuda['cuenta'].' <'.$deuda['monto'].'>';
            })->implode(" ");
        }

        if( $atencionesFallecido->count() ){
            $atencionFallecido = $atencionesFallecido->first();
            $message = "El paciente FALLECIO el ".Carbon::parse($atencionFallecido->fechaEgreso)->format('d/m/Y')."  Cuenta: ".$atencionFallecido->IdCuentaAtencion;
            if($deudasText) $message .= "\nDeudas: ".$deudasText;
            $messages[] = $message;

            $deudasText = "<FALLECIDO> ".$deudasText;

            if($historia = Procedure::HistoriasClinicasXIdPaciente($IdPaciente)){
                if($historia->IdTipoHistoria==2 || $historia->IdTipoHistoria==3){
                    $message = "NO esta ACTIVA la HISTORIA \nVerifique ESTADO en opcion ARCHIVO CLINICO -> HISTORIA CLINICA";
                    $messages[] = $message;

                    $deudasText = $message.' '.$deudasText;
                }
            }
        }

        $data = [
            'deudas' => $deudas,
            'deudasText' => $deudasText,
            'messages' => $messages,
        ];
        // dd($data);
        return $data;
    }
}
