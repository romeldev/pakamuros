<?php

namespace Modules\Laboratorio\Models;

use App\Models\ModelBase;

class Examen extends ModelBase
{
    protected $table = 'Examenes';
    protected $primaryKey = 'IdExamen';
    protected $orderBy = 'Prioridad';
    protected $orderDirection = 'DESC';


    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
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
        'HoraTomaPrueba' => 'datetime:H:i',
        'child' => 'boolean',
        'examen_id' => 'integer',
        'clave_e' => 'integer',
        'FechaVerificacion' => 'datetime:d-m-Y h:i A'
    ];
}
