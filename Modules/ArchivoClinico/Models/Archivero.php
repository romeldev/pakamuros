<?php

namespace Modules\ArchivoClinico\Models;

use App\Models\ModelBase;
use App\Models\Servicio;
use App\User;

class Archivero extends ModelBase
{
    protected $table = 'arch_archiveros';

    protected $fillable = [
        "empleado_id",
        "observaciones"
    ];

    public $casts = [
        'empleado_id' => 'integer',
    ];

    public function empleado()
    {
        return $this->belongsTo(User::class, 'empleado_id');
    }

    public function servicios()
    {
        //servicios
        return $this->belongsToMany(
            Servicio::class,
            'SIGH.dbo.ArchiveroServicio',
            'IdEmpleado',
            'IdServicio',
            'empleado_id',
            'IdServicio',
        );
    }

    public function digitos_asignados()
    {
        return $this->belongsToMany(ColorDigito::class, 'arch_archivero_colordigito');
    }

    public function citas_asignadas()
    {
        return $this->hasMany(CitaAsignada::class, 'empleado_id', 'empleado_id');
    }
}
