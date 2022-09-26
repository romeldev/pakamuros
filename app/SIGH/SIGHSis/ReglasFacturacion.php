<?php

namespace App\SIGH\SIGHSis;

use App\SIGH\SIGHCommon\FactCatalogoServiciosHosp;
use App\SIGH\SIGHCommon\Parametro;
use App\SIGH\SIGHCommon\TipoFinanciamiento;

class ReglasFacturacion
{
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
        return $parametro? $parametro->ValorInt: null;
    }

    public static function CatalogoServiciosHospSeleccionarPorId($IdCatalogoServicio, $IdTipoFinanciamiento)
    {
        return FactCatalogoServiciosHosp::firstWhere([
            'IdProducto' => $IdCatalogoServicio,
            'IdTipoFinanciamiento' => $IdTipoFinanciamiento,
        ]);
    }
}