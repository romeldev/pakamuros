<?php

namespace Modules\Common\Models;

use App\Models\ModelBase;

class EmpleadoEspecialidad  extends ModelBase
{
    protected $table = 'EmpleadosEspecialidades'; 

    protected $primaryKey = null;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'IdEmpleado',
        'IdEspecialidad',
    ];

    protected $casts = [
        'IdEmpleado' => 'integer',
        'IdEspecialidad' => 'integer',
    ];

    public function especialidad()
    {
        return $this->belongsTo(CatalogoEspecialidad::class, 'IdEspecialidad', 'IdEspecialidad')->withDefault();
    }
}
