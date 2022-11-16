<?php

namespace App\SIGH\SIGHSis;

use App\Services\Parametros;
use App\Services\ProcedureEXT;
use App\Services\ProcedureSIS;
use App\SIGH\SIGHModels\Common\SisFiliacion;
use sghTipoServicio;

class ReglasSISgalenhos
{

    public static function ChequeaCodigoEstablecimientoAdscripcion($lcCodigoEstablecimientoAdscripcion, $ml_IdTipoServicio, $lnIdOrigenDelPacienteDesdeFUA, $lcCodigoPrestacion)
    {
        $message = "";
        if (Parametros::SeleccionaFilaParametro('326')  != "S") {
            return $message;
        }

        if ($lcCodigoEstablecimientoAdscripcion == "") {
            $message = "Ese paciente no tiene CODIGO DE ESTABLECIMIENTO DE ADSCRIPCION";
        } else {
            if (Parametros::SeleccionaFilaParametro('280') != $lcCodigoEstablecimientoAdscripcion) {
                dd('TODO: analizar adscripcion cuando parametro !=280');
                if (Parametros::SeleccionaFilaParametro('282') == "S") {

                    ProcedureSIS::m_eessXcodigoRenaes($lcCodigoEstablecimientoAdscripcion);
                    // Centro de Salud
                    // If lcCodigoPrestacion <> "" Then
                    // If Sis_m_ServiciosDevuelveSiEsPreventivo(lcCodigoPrestacion) <> 1 Then
                    //     Sis_m_ee_ssDevuelveCodigoSIS lcCodigoEstablecimientoAdscripcion, lcCodigoSis, lcEstablecimientoOrigen
                    //     $message = "El Paciente SIS est� ADSCRITO en el Establecimiento: " & _
                    //             lcEstablecimientoOrigen & Chr(13) & "s�lo se puede usar CODIGO PRESTACION de SERVICIOS PREVENTIVOS - RC01 "
                    // End If
                }
            } else {
                // 'Hospital
                if ($ml_IdTipoServicio == sghTipoServicio::sghConsultaExterna) {

                    dd('TODO: analizar en consulta extera');
                    if (!($lnIdOrigenDelPacienteDesdeFUA == "4" || $lnIdOrigenDelPacienteDesdeFUA == "6")) { //'Referido CE, ContraReferido
                        self::Sis_m_ee_ssDevuelveCodigoSIS($lcCodigoEstablecimientoAdscripcion, $lcCodigoSis, $lcEstablecimientoOrigen);
                        $message = "El Paciente SIS esta ADSCRITO en el Establecimiento: $lcEstablecimientoOrigen solo se puede atender en CONSULTORIOS EXTERNOS si es REFERIDO";
                    }
                }

                if ($ml_IdTipoServicio == sghTipoServicio::sghHospitalizacion) {
                    dd('TODO: analizar en hospitalizacion');
                    //  'PAOLA
                    //  'If Not (lnIdOrigenDelPacienteDesdeFUA = "4" Or lnIdOrigenDelPacienteDesdeFUA = "6") Then 'Referido CE, ContraReferido
                    //   '  Sis_m_ee_ssDevuelveCodigoSIS lcCodigoEstablecimientoAdscripcion, lcCodigoSis, lcEstablecimientoOrigen
                    //  '   $message = "El Paciente SIS est� ADSCRITO en el Establecimiento: " & _
                    //   '                 lcEstablecimientoOrigen & Chr(13) & "s�lo se puede HOSPITALIZAR si es REFERIDO"
                    //  'End If
                }

                if ($ml_IdTipoServicio == sghTipoServicio::sghEmergenciaConsultorios) {
                } else {
                    //'Algun procedimiento
                }
            }
        }

        return $message;
    }

    public static function Sis_m_ee_ssDevuelveCodigoSIS($lcCodigoRenaes, &$lcCodigoSis, &$lcDescripcion)
    {
        $data = ProcedureSIS::m_eessXcodigoRenaes($lcCodigoRenaes);
        $row = $data[0] ?? null;
        if ($row) {
            $lcCodigoSis = trim($row['pre_IdEESS']);
            $lcDescripcion = $row['pre_Nombre'];
        }
    }

    public static function SisFuaAtencionSeleccionarPorCuenta($lnIdCuentaAtencion)
    {
        return ProcedureEXT::SisFuaAtencionSeleccionarPorId($lnIdCuentaAtencion);
    }

    public static function SisFiliacionesDevuelveKEY(
        $ApellidoPaterno,
        $ApellidoMaterno,
        $PrimerNombre,
        $FechaNacimiento
    ){

        // dd($ApellidoPaterno,
        // $ApellidoMaterno,
        // $PrimerNombre,
        // $FechaNacimiento);

        // exec SisFiliacionesDevuelveKEY Paterno, Materno, Pnombre, Fnacimiento
        $sisFiliacion = SisFiliacion::where('paterno', $ApellidoPaterno)
            ->where('materno', $ApellidoMaterno)
            ->where('pnombre', $PrimerNombre)
            // ->whereDate('fnacimiento', $FechaNacimiento )
            ->first();
        return $sisFiliacion;
    }
}
