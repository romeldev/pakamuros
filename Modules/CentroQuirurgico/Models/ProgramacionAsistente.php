<?php

namespace App\Modules\CentroQuirurgico\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramacionAsistente extends Model
{
    /**
     * Tabla asociada con el modelo.
     *
     * @var string
     */

    protected $table = 'CQX_ProgramacionAsistentes';

    /**
     *  Deshabilitamos el autoincremental
     */

    public $incrementing = false;

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'IdProgramacionAsistente';

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'IdProgramacionAsistente',
        'IdSolicitudSalaOperaciones',
        'IdEmpleado',
    ];
}
