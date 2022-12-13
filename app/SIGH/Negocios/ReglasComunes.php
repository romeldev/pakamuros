<?php

namespace App\SIGH\Negocios;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\FactCatalogoBienInsumo;
use App\SIGH\Models\Common\FactCatalogoServicio;

class ReglasComunes {

    public static function DevuelveNombreMedicamentoOServicioSegunId($IdBienOServicio, $lnBienOServicio){
        $nombre = "";
        if( $lnBienOServicio == sghTipoProducto_sghbien){
            $item = FactCatalogoBienInsumo::find($IdBienOServicio);
            $nombre = $item->Codigo . " " . $item->Nombre;
        }else{
            $item = FactCatalogoServicio::find($IdBienOServicio);
            $nombre = $item->Codigo . " " . $item->Nombre;
        }
        return $nombre;
    }


    public static function TiposCondicionPacienteCondicionAlEstablecimientoYservicio(
        $FechaIngreso,
        $IdAtencion,
        $IdServicio,
        $IdPaciente
    )
    {
        $IdCondicionEstablecimiento = 1;
        $IdCondicionServicio = 1;

        $atenciones = Atencion::where('idEstadoAtencion', '>=', 1)
            ->where('IdPaciente', $IdPaciente)
            ->where('IdAtencion', '<>', $IdAtencion)
            ->whereDate('FechaIngreso', '<=', $FechaIngreso)
            ->orderBy('FechaIngreso', 'desc')
            ->orderBy('HoraIngreso', 'desc')
            ->select([
                'FechaIngreso',
                'IdTipoCondicionAlEstab',
                'IdTipoCondicionAlServicio',
                'IdServicioIngreso'
            ])
            ->get();

        // $atenciones = Procedure::TiposCondicionPacienteCondicionAlEstablecimientoYservicio($IdPaciente, Format($FechaIngreso, 'd-m-Y'), $IdAtencion);
        // $atenciones = collect($atenciones);

        $atenciones = Atencion::where('idEstadoAtencion', '>=', 1)
            ->where('IdPaciente', $IdPaciente)
            ->where('IdAtencion', '<>', $IdAtencion)
            ->whereDate('FechaIngreso', '<=', $FechaIngreso)
            ->orderBy('FechaIngreso', 'desc')
            ->orderBy('HoraIngreso', 'desc')
            ->select([
                'IdAtencion',
                'FechaIngreso',
                'idTipoCondicionAlEstab',
                'idTipoCondicionAlServicio',
                'IdServicioIngreso'
            ])
            ->get();

        // dd([
        //     'FechaIngreso' => $FechaIngreso,
        //     'IdAtencion' => $IdAtencion,
        //     'IdPaciente' => $IdPaciente,
        //     'atenciones' => $atenciones->toArray(),
        //     'atenciones2' => $atenciones2->toArray(),
        // ]);


        if($atenciones->count()==0){
            $IdCondicionEstablecimiento = sghTipoCondicion_sghTipoCondicionNuevo;
            $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionNuevo;
        }else{
            $atencionEstablecimiento = $atenciones->first();

            $atencionServicio = $atenciones->where('IdServicioIngreso', $IdServicio)->first();

            // dd([
            //     'atencionEstablecimiento' => $atencionEstablecimiento? $atencionEstablecimiento->toArray(): null,
            //     'atencionServicio' => $atencionServicio? $atencionServicio->toArray(): null,
            // ]);

            switch ($atencionEstablecimiento->idTipoCondicionAlEstab) {

                case sghTipoCondicion_sghTipoCondicionNuevo:
                    switch ($atencionEstablecimiento->idTipoCondicionAlServicio) {
                        case sghTipoCondicion_sghTipoCondicionNuevo:          //'N,N
                            if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso) ) {
                                $IdCondicionEstablecimiento = sghTipoCondicion_sghTipoCondicionContinuador;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionNuevo;
                                } else {

                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionReingresante;
                                    }
                                }
                            } else {
                                $IdCondicionEstablecimiento = sghTipoCondicion_sghTipoCondicionReingresante;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionNuevo;
                                } else {
                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionReingresante;
                                    }
                                }
                            }
                            break;
                        case sghTipoCondicion_sghTipoCondicionReingresante:   //'N,R
                            if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                $IdCondicionEstablecimiento = sghTipoCondicion_sghTipoCondicionContinuador;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionNuevo;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionContinuador;
                                }
                            } else {

                                $IdCondicionEstablecimiento = sghTipoCondicion_sghTipoCondicionReingresante;
                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionNuevo;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionContinuador;
                                }
                            }
                            break;
                        case sghTipoCondicion_sghTipoCondicionContinuador:    //'N,C
                            if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                $IdCondicionEstablecimiento = sghTipoCondicion_sghTipoCondicionContinuador;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionNuevo;
                                } else {

                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionReingresante;
                                    }
                                }
                            } else {
                                $IdCondicionEstablecimiento = sghTipoCondicion_sghTipoCondicionReingresante;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionNuevo;
                                } else {
                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionReingresante;
                                    }
                                }
                            }
                            break;
                    }
                    break;
                case sghTipoCondicion_sghTipoCondicionReingresante:
                    switch ($atencionEstablecimiento->idTipoCondicionAlServicio) {
                        case sghTipoCondicion_sghTipoCondicionNuevo:          //'R,N
                            $IdCondicionEstablecimiento = sghTipoCondicion_sghTipoCondicionContinuador;

                            if( $atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionNuevo;
                            } else {

                                if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                    $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionContinuador;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionReingresante;
                                }
                            }
                            break;
                        case sghTipoCondicion_sghTipoCondicionReingresante:   //'R,R
                            $IdCondicionEstablecimiento = sghTipoCondicion_sghTipoCondicionContinuador;

                            if( $atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionNuevo;
                            } else {
                                $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionContinuador;
                            }
                            break;
                        case sghTipoCondicion_sghTipoCondicionContinuador:    //'R,C
                            $IdCondicionEstablecimiento = sghTipoCondicion_sghTipoCondicionContinuador;

                            if( $atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionNuevo;
                            } else {

                                if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                    $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionContinuador;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionReingresante;
                                }
                            }
                            break;
                    }
                    break;
                case sghTipoCondicion_sghTipoCondicionContinuador:
                    switch ($atencionEstablecimiento->idTipoCondicionAlServicio) {
                        case sghTipoCondicion_sghTipoCondicionNuevo:          //'C,N
                            if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                $IdCondicionEstablecimiento = sghTipoCondicion_sghTipoCondicionContinuador;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionNuevo;
                                } else {

                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionReingresante;
                                    }
                                }
                            } else {
                                $IdCondicionEstablecimiento = sghTipoCondicion_sghTipoCondicionReingresante;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionNuevo;
                                } else {

                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionReingresante;
                                    }
                                }
                            }
                            break;
                        case sghTipoCondicion_sghTipoCondicionReingresante:   //'C,R
                            if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                $IdCondicionEstablecimiento = sghTipoCondicion_sghTipoCondicionContinuador;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionNuevo;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionContinuador;
                                }
                            } else {
                                $IdCondicionEstablecimiento = sghTipoCondicion_sghTipoCondicionReingresante;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionNuevo;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionContinuador;
                                }
                            }
                            break;
                        case sghTipoCondicion_sghTipoCondicionContinuador:    //'C,C
                            if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                $IdCondicionEstablecimiento = sghTipoCondicion_sghTipoCondicionContinuador;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionNuevo;
                                } else {

                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionReingresante;
                                    }
                                }
                            } else {
                                $IdCondicionEstablecimiento = sghTipoCondicion_sghTipoCondicionReingresante;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionNuevo;
                                } else {

                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion_sghTipoCondicionReingresante;
                                    }
                                }
                            }
                            break;
                    }
                    break;
            }
        }

        return [
            'IdCondicionEstablecimiento' => $IdCondicionEstablecimiento,
            'IdCondicionServicio' => $IdCondicionServicio,
        ];
    }
}
