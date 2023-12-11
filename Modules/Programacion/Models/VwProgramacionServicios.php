<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSIGH;


class VwProgramacionServicios extends ModelSIGH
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
        'DenominacionUps',
        'CodigoSuSalusUps',
        'IdEspecialidad',
        'DenominacionServicio',
        'IdServicioCatalogo',
        'DenominacionServicioCatalogo',
        'CodigoSuSaludServicioCatalogo',
        'IdTipoServicio',
        'DescripcionTipoServicio',
        'Programaciones',
    ];
    protected $casts = [
        'IdPeriodoProgramacion' => 'integer',
        'IdDepartamento' => 'integer',
        'IdUps' => 'integer',        
        'IdEspecialidad' => 'integer',
        'IdServicioCatalogo' => 'integer',
        'IdTipoServicio' => 'integer',
        
    ];

   
 
}
