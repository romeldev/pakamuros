<?php

namespace Modules\Emergencia\Models;

use App\SIGH\Models\Common\ModelEXT;
use App\SIGH\Models\Maestra\Edad;

class TriajeValorNormal extends ModelEXT {

    protected $table = "TriajeValorNormal";

    protected $primaryKey = 'IdTriajeValorNormal';

    protected $fillable = [
        'IdTriajeVariable',
        'EdadInicialEnDia',
        'EdadFinalEnDia',
        'ValorNormalMinimo',
        'ValorNormalMaximo',
        'ValorCoherenteMinimo',
        'ValorCoherenteMaximo',
        'EstadoPaciente',
        'SexoPaciente',
        'FechaVigencia',
    ];

    protected $casts = [
        'IdTriajeVariable' => 'integer',
        'SexoPaciente' => 'integer',
    ];


    public static function valoresNormales($IdTipoSexo, $IdTipoEdad, $Edad)
    {
        $edadEnDias = 0;

        if($IdTipoEdad==Edad::YEARS) {
            $edadEnDias = $Edad * 365;
        }else if($IdTipoEdad==Edad::MONTHS) {
            $edadEnDias = $Edad * 30;
        }else if($IdTipoEdad==Edad::DAYS) {
            $edadEnDias = $Edad;
        }

        $EdadDias300Anios = 300 * 365;

        $data = TriajeValorNormal::query()
            ->where(function($query) use($IdTipoSexo){
                return $query->where('SexoPaciente', $IdTipoSexo)->orWhere('SexoPaciente', 0);
            })
            ->where('EdadInicialEnDia', '<=', $edadEnDias)
            ->whereRaw("$edadEnDias <= ISNULL(EdadFinalEnDia, $EdadDias300Anios)")
            ->get();

        return $data;
    }

    
}
