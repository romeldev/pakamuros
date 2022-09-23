<?php

namespace App\SIGH\SIGHCommon;

use App\Services\Procedure;
use sghTipoNumeracionDeNroHistoria;

class DOHistoriaClinica extends ModelSIGH {

    protected $table = 'HistoriasClinicas';
    protected $primaryKey = 'IdPaciente';

    protected $fillable = [
        'IdTipoNumeracionAnterior',
        'NroHistoriaClinicaAnterior',
        'IdTipoNumeracion',
        'NroHistoriaClinica',
        'FechaCreacion',
        'FechaPasoAPasivo',
        'IdTipoHistoria',
        'IdEstadoHistoria',
        'IdPaciente',
    ];

    public static function insertar(DOHistoriaClinica &$DOHistoriaClinica)
    {
        dd('DOHistoriaClinica.php > insertar()');
    }

    public function actualizar()
    {

    }

    public function eliminar()
    {

    }


    public static function GenerarNroHistoria($lTipoNumeracion)
    {
        $lnNroHistoriaClinica = Procedure::HistoriasClinicasGenerarNroHistoria($lTipoNumeracion);

        if($lTipoNumeracion == sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica){
            $rsTmp1 = Procedure::HistoriasClinicasSeleccionarPorId($lnNroHistoriaClinica);

            if(count($rsTmp1)) {
                $rsTmp1 = Procedure::HistoriasClinicasUltimoGenerado();
                $lnNroHistoriaClinica = $rsTmp1[0]->NroHistoriaClinica + 1;
                Procedure::generadorNroHistoriaClinicaActualizaNroHistoria($lnNroHistoriaClinica);
            }
        }
        return $lnNroHistoriaClinica;
    }
}