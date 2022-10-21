<?php

namespace App\SIGH\SIGHGalen;

use sghTipoCondicion;

class Condicion
{
    public function TiposCondicionPacienteCondicionAlEstablecimientoYservicio(
        &$IdCondicionEstablecimiento,
        &$IdCondicionServicio,
        $FechaIngreso,
        $IdAtencion,
        $IdServicio
    )
    {
        $atenciones = collect([]);

        $atencionEstablecimiento = $atenciones->first();
        $atencionServicio = $atenciones->where('IdServicioIngreso', $IdServicio)->first();

        switch ($atencionEstablecimiento->idTipoCondicionAlEstab) {
            case sghTipoCondicionn::sghTipoCondicionNuevo:
                switch ($atencionEstablecimiento->idTipoCondicionAlServicio) {
                    case sghTipoCondicion::sghTipoCondicionNuevo:          //'N,N
                        if (Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                            $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                            if ($atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                            } else {

                                if (Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                }
                            }
                        } else {
                            $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionReingresante;

                            if ($atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                            } else {
                                if (Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                }
                            }
                        }
                        break;
                    case sghTipoCondicion::sghTipoCondicionReingresante:   //'N,R
                        if (Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                            $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                            if ($atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                            } else {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                            }
                        } else {
                            $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionReingresante;

                            if ($atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                            } else {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                            }
                        }
                        break;
                    case sghTipoCondicion::sghTipoCondicionContinuador:    //'N,C
                        if (Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                            $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                            if ($atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                            } else {

                                if (Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                }
                            }
                        } else {
                            $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionReingresante;

                            if ($atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                            } else {
                                if (Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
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
                switch ($atencionEstablecimiento->idTipoCondicionAlServicio) {
                    case sghTipoCondicion::sghTipoCondicionNuevo:          //'R,N
                        $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                        if ($atencionServicio == null) {
                            $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                        } else {

                            if (Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                            } else {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                            }
                        }
                        break;
                    case sghTipoCondicion::sghTipoCondicionReingresante:   //'R,R
                        $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                        if ($atencionServicio == null) {
                            $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                        } else {
                            $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                        }
                        break;
                    case sghTipoCondicion::sghTipoCondicionContinuador:    //'R,C
                        $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                        if ($atencionServicio == null) {
                            $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                        } else {

                            if (Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                            } else {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                            }
                        }
                        break;
                }
                break;
            case sghTipoCondicion::sghTipoCondicionContinuador:
                switch ($atencionEstablecimiento->idTipoCondicionAlServicio) {
                    case sghTipoCondicion::sghTipoCondicionNuevo:          //'C,N
                        if (Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                            $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                            if ($atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                            } else {

                                if (Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                }
                            }
                        } else {
                            $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionReingresante;

                            if ($atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                            } else {

                                if (Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                }
                            }
                        }
                        break;
                    case sghTipoCondicion::sghTipoCondicionReingresante:   //'C,R
                        if (Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                            $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                            if ($atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                            } else {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                            }
                        } else {
                            $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionReingresante;

                            if ($atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                            } else {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                            }
                        }
                        break;
                    case sghTipoCondicion::sghTipoCondicionContinuador:    //'C,C
                        if (Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                            $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                            if ($atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                            } else {

                                if (Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                }
                            }
                        } else {
                            $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionReingresante;

                            if ($atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                            } else {

                                if (Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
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
