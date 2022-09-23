<?php

namespace App\SIGH\SIGHSis;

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
}