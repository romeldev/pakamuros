<?php

namespace App\SIGH\SIGHModels\Common;

use App\Models\ModelSIGH;
use App\Services\Procedure;
use sghTipoNumeracionDeNroHistoria;
use function App\SIGH\SIGHCommon\dd;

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

    public static function generate($IdTipoNumeracion)
    {
        if($IdTipoNumeracion == 3) {
            $generador = GeneradorNroHistoriaClinica::where([
                'IdTipoNumeracion' => $IdTipoNumeracion,
                'estado' => 1
            ])->orderBy('IdNumerador')->first();

            $NroHistoriaClinica = $generador->NroHistoriaClinica;
            if($NroHistoriaClinica != 0) {
                // pone el estado a cero para que ya no pueda usarse el numero otra vez
                $generador->update(['estado' => 0]);
            }
        }else {
            $generador = GeneradorNroHistoriaClinica::where([
                'IdTipoNumeracion' => $IdTipoNumeracion,
                'estado' => 1
            ])->orderBy('IdNumerador')->first();

            $NroHistoriaClinica = $generador->NroHistoriaClinica+1;
            $generador->update(['NroHistoriaClinica' => $NroHistoriaClinica+1]);
        }

        if($IdTipoNumeracion == sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica){
            $historia = HistoriaClinica::find($NroHistoriaClinica);
            if($historia) {
                dd('HistoriaClinica.php > GenerarNroHistoria actualiza NroHistoria');
                $ultimaHistoria = HistoriaClinica::orderBy('NroHistoriaClinica', 'desc')->first();
                $NroHistoriaClinica = $ultimaHistoria->NroHistoriaClinica + 1;
                GeneradorNroHistoriaClinica::where('IdNumerador', 17)->update(['NroHistoriaClinica' => $NroHistoriaClinica]);
            }
        }

        return $NroHistoriaClinica;
    }

    //NO usuado
    public static function GenerarNroHistoria($IdTipoNumeracion)
    {
        $NroHistoriaClinica = Procedure::HistoriasClinicasGenerarNroHistoria($IdTipoNumeracion);

        if($IdTipoNumeracion == sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica){
            $rsTmp1 = Procedure::HistoriasClinicasSeleccionarPorId($NroHistoriaClinica);
            if(count($rsTmp1)) {
                dd('HistoriaClinica.php > GenerarNroHistoria actualiza NroHistoria');
                $rsTmp1 = Procedure::HistoriasClinicasUltimoGenerado();
                $NroHistoriaClinica = $rsTmp1[0]->NroHistoriaClinica + 1;
                Procedure::generadorNroHistoriaClinicaActualizaNroHistoria($NroHistoriaClinica);
            }
        }
        return $NroHistoriaClinica;
    }

    public static function nextNumero($IdTipoNumeracion)
    {
        $generador = GeneradorNroHistoriaClinica::firstWhere([
            'Estado' => 1,
            'IdTipoNumeracion' => $IdTipoNumeracion,
        ]);

        $actual = 0;

        if($generador)  $actual = $generador->NroHistoriaClinica?? 0;

        return $actual+1;
    }
}
