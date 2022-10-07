<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;
use App\Services\Procedure;
use sghTipoNumeracionDeNroHistoria;

class GeneradorNroHistoriaClinica extends ModelSIGH {

    protected $table = 'GeneradorNroHistoriaClinica';
    protected $primaryKey = 'IdNumerador';

    protected $fillable = [
        'IdNumerador',
        'NroHistoriaClinica',
        'Estado',
        'IdTipoNumeracion',
    ];

    protected $casts = [
        'IdNumerador' => 'integer',
        'IdTipoNumeracion' => 'integer',
    ];

    //NO usuado
    public static function GenerarNroHistoria($IdTipoNumeracion)
    {
        $lnNroHistoriaClinica = Procedure::HistoriasClinicasGenerarNroHistoria($IdTipoNumeracion);


        if($IdTipoNumeracion == sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica){
            $rsTmp1 = Procedure::HistoriasClinicasSeleccionarPorId($lnNroHistoriaClinica);
            if(count($rsTmp1)) {
                dd('HistoriaClinica.php > GenerarNroHistoria actualiza NroHistoria');
                $rsTmp1 = Procedure::HistoriasClinicasUltimoGenerado();
                $lnNroHistoriaClinica = $rsTmp1[0]->NroHistoriaClinica + 1;
                Procedure::generadorNroHistoriaClinicaActualizaNroHistoria($lnNroHistoriaClinica);
            }
        }
        return $lnNroHistoriaClinica;
    }

    public static function nextNumero($IdTipoNumeracion)
    {
        $generador = GeneradorNroHistoriaClinica::firstWhere('IdTipoNumeracion', $IdTipoNumeracion);

        $actual = 0;

        if($generador)  $actual = $generador->NroHistoriaClinica?? 0;

        return $actual+1;
    }
}
