<?php

namespace Modules\Laboratorio\Models;

use App\Models\ModelBase;

class Examen extends ModelBase
{
    protected $table = 'Examenes';
    protected $primaryKey = 'IdExamen';

    protected $fillable = [
        'IdOrdenLaboratorio',
        'IdAreaLaboratorio',
        'Descripcion',
        'Comentarios',
        'FechaValidacion',
        'HoraValidadcion',
        'FechaTomaPrueba',
        'HoraTomaPrueba',
        'TipoMuestra',
        'examen_id',
        'child',
        'prioridad',
        'custom_view',
        'clave_e',
        'empleado_id'
    ];

    protected $casts = [
        'HoraTomaPrueba'        => 'datetime:H:i',
        'child'                 => 'boolean',
        'examen_id'             => 'integer',
        'IdOrdenLaboratorio'    => 'integer',
        'IdAreaLaboratorio'     => 'integer',
        'empleado_id'           => 'integer',
        'clave_e'               => 'integer',
        'FechaVerificacion'     => 'datetime:d-m-Y h:i A'
    ];

    public function area()
    {
        return $this->belongsTo(Area::class, 'IdAreaLaboratorio', 'IdAreaLaboratorio');
    }
}
