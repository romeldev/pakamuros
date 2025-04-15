<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class Reporte extends ModelBase
{
    protected $table = 'cqx_reportes';

    public $primaryKey = 'IdReporte';
    
    public $timestamps = false;

    protected $fillable = [
        'IdProgramacion',
        'Tipo',
        'Contenido',
        'IdUsuario',
        'FechaCreacion',
        'Estado'
    ];

    protected $casts = [
        'IdProgramacion' => 'integer',
        'Contenido' => 'array',
        'FechaCreacion' => 'datetime',
    ];
    public function programacion()
    {
        return $this->belongsTo(Programacion::class, 'IdProgramacion', 'IdProgramacion');
    }
    public function detalleLVCS()
    {
        return $this->hasMany(ReporteDetalleLVCS::class, 'IdReporte', 'IdReporte');
    }

}
