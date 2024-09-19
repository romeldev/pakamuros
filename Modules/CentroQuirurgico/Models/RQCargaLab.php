<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use Modules\Laboratorio\Models\v1\ExamenPlantilla;
use Modules\Laboratorio\Models\v1\PruebaPlantilla;

class RQCargaLab extends ModelBase
{
    protected $table = 'CqxRqCargasLab';

    protected $fillable = [
        'Campo',
        'IdExamenPlantilla',
        'CodigoInternoPrueba',
    ];

    public static function CamposLaboratorio()
    {
        return collect([
            'Hemoglobina',
            'Hematocrito',
            'Plaquetas',
            'GrupoSanguineo',
            'FactorRH',
            'TiempoProtrombina',
            'TiempoTromboplastina',
            'INR',
            'Glucosa',
            'Urea',
            'Creatinina',
            'Sodio',
            'Potasio',
            'Cloro',
            'VIH',
            'HeptatitisB',
            'Sifilis',
        ])->sort()->values();
    }

    public function examenPlantilla()
    {
        return $this->belongsTo(ExamenPlantilla::class, 'IdExamenPlantilla')->withDefault();
    }

    public function pruebaPlantilla()
    {
        return $this->belongsTo(PruebaPlantilla::class, 'CodigoInternoPrueba', 'CodigoInterno')->withDefault();
    }
}
