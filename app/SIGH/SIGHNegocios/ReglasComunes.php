<?php

namespace App\SIGH\SIGHNegocios;

use App\Services\Procedure;
use App\SIGH\SIGHCommon\FactCatalogoBienInsumo;
use App\SIGH\SIGHCommon\FactCatalogoServicio;
use sghTipoCondicion;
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


    public static function TiposCondicionPacienteCondicionAlEstablecimientoYservicio(
        &$IdCondicionEstablecimiento,
        &$IdCondicionServicio,
        $FechaIngreso,
        $IdAtencion,
        $IdServicio,
        $IdPaciente
    )
    {

        // dd($FechaIngreso);

        // $atenciones = Procedure::TiposCondicionPacienteCondicionAlEstablecimientoYservicio('50439', '24-09-2022', '13');
        $atenciones = Procedure::TiposCondicionPacienteCondicionAlEstablecimientoYservicio($IdPaciente, Format($FechaIngreso, 'd-m-Y'), $IdAtencion);
        $atenciones = collect($atenciones);

        if($atenciones->count()==0){
            $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionNuevo;
            $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
        }else{
            $atencionEstablecimiento = $atenciones->first();
            $atencionServicio = $atenciones->where('IdServicioIngreso', $IdServicio)->first();

            switch ($atencionEstablecimiento->IdTipoCondicionAlEstab) {
                case sghTipoCondicion::sghTipoCondicionNuevo:
                    switch ($atencionEstablecimiento->IdTipoCondicionAlServicio) {
                        case sghTipoCondicion::sghTipoCondicionNuevo:          //'N,N
                            if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso) ) {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {

                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                    }
                                }
                            } else {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionReingresante;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {
                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                    }
                                }
                            }
                            break;
                        case sghTipoCondicion::sghTipoCondicionReingresante:   //'N,R
                            if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                }
                            } else {

                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionReingresante;
                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                }
                            }
                            break;
                        case sghTipoCondicion::sghTipoCondicionContinuador:    //'N,C
                            if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {

                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                    }
                                }
                            } else {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionReingresante;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {
                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                    }
                                }
                            }
                            break;
                    }
                    break;
                case sghTipoCondicion::sghTipoCondicionReingresante:
                    switch ($atencionEstablecimiento->IdTipoCondicionAlServicio) {
                        case sghTipoCondicion::sghTipoCondicionNuevo:          //'R,N
                            $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                            if( $atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                            } else {

                                if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                }
                            }
                            break;
                        case sghTipoCondicion::sghTipoCondicionReingresante:   //'R,R
                            $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                            if( $atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                            } else {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                            }
                            break;
                        case sghTipoCondicion::sghTipoCondicionContinuador:    //'R,C
                            $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                            if( $atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                            } else {

                                if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                }
                            }
                            break;
                    }
                    break;
                case sghTipoCondicion::sghTipoCondicionContinuador:
                    switch ($atencionEstablecimiento->IdTipoCondicionAlServicio) {
                        case sghTipoCondicion::sghTipoCondicionNuevo:          //'C,N
                            if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {

                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                    }
                                }
                            } else {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionReingresante;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {

                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                    }
                                }
                            }
                            break;
                        case sghTipoCondicion::sghTipoCondicionReingresante:   //'C,R
                            if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                }
                            } else {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionReingresante;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                }
                            }
                            break;
                        case sghTipoCondicion::sghTipoCondicionContinuador:    //'C,C
                            if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {

                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                    }
                                }
                            } else {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionReingresante;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {

                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                    }
                                }
                            }
                            break;
                    }
                    break;
            }
        }
    }
}
