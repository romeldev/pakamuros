<?php

namespace App\SIGH\SIGHNegocios;

use App\SIGH\SIGHCommon\FactCatalogoBienInsumo;
use App\SIGH\SIGHCommon\FactCatalogoServicio;
use sghTipoProducto;

class ReglasComunes {

    public static function DevuelveNombreMedicamentoOServicioSegunId($IdBienOServicio, $lnBienOServicio){
        $nombre = "";
        if( $lnBienOServicio == sghTipoProducto::sghbien){
            $item = FactCatalogoBienInsumo::find($IdBienOServicio);
            $nombre = $item->Codigo . " " . $item->Nombre;
        }else{
            $item = FactCatalogoServicio::find($IdBienOServicio);
            $nombre = $item->Codigo . " " . $item->Nombre;
        }
        return $nombre;
    }
}