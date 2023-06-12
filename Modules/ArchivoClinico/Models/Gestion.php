<?php

namespace Modules\ArchivoClinico\Models;

use App\Models\ModelBase;
use App\User;

class Gestion extends ModelBase
{
    protected $table = 'arch_gestiones';

    protected $fillable = [
        'fecha_apertura',
        'fecha_cierre',
        'estado',
        'docs_procesados',
        'empleado_id',
    ];

    public $casts = [
        'fecha_apertura'    => 'datetime',
        'fecha_cierre'      => 'datetime',
        'estado'            => 'string',
        'docs_procesados'   => 'integer',
        'empleado_id'       => 'integer',
    ];

    public function empleado(){
        return $this->belongsTo(User::class, 'empleado_id');
    }

    public function scopeAperturado($query){
        return $query->whereNull('fecha_cierre');
    }
}
