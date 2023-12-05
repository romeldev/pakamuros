<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSISRRHH;


class VwProgramacionServicios extends ModelSISRRHH
{
 
    protected $table = 'VwProgramacionServicios'; 
    protected $primaryKey = null;

    protected $fillable = [
        'IdPeriodoProgramacion',
        'Anio',
        'Mes',
        'PeriodoProgramacion',
        'IdDepartamento',
        'DenominacionDepartamento',
        'IdUps',
        'IdUpsPlantilla',
        'DenominacionUpsPlantilla',
        'CodigoSuSalusUpsPlantilla',
        'IdServicio',
        'DenominacionServicio',
        'IdServicioPlantilla',
        'DenominacionServicioPlantilla',
        'CodigoSuSaludServicioPlantilla',
        'IdTipoServicio',
        'DescripcionTipoServicio',
        'Programaciones',
    ];
    protected $casts = [
        'IdPeriodoProgramacion' => 'integer',
        'IdDepartamento' => 'integer',
        'IdUps' => 'integer',
        'IdUpsPlantilla' => 'integer',
        'IdServicio' => 'integer',
        'IdServicioPlantilla' => 'integer',
        'IdTipoServicio' => 'integer',
        
    ];

   
 
}
