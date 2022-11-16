<?php

namespace App\SIGH\SIGHModels\Common;

use App\Models\ModelSIGH;
use App\Services\Procedure;
use sghTipoNumeracionDeNroHistoria;
use function App\SIGH\SIGHCommon\dd;

class HistoriaClinica extends ModelSIGH {

    protected $table = 'HistoriasClinicas';

    protected $primaryKey = 'NroHistoriaClinica';

    public $incrementing = false;

    protected $fillable = [
        'IdTipoNumeracionAnterior',
        'NroHistoriaClinicaAnterior',
        'IdTipoNumeracion',
        'FechaCreacion',
        'FechaPasoAPasivo',
        'IdTipoHistoria',
        'IdEstadoHistoria',
        'IdPaciente',
    ];

    protected $casts = [
        'FechaCreacion' => 'datetime',
        'FechaPasoAPasivo' => 'datetime',
    ];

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
}
