<?php

namespace App\Modules\CentroQuirurgico\Models;

use Illuminate\Database\Eloquent\Model;

class OrdenOperatoria extends Model
{
    /**
     * Tabla asociada con el modelo.
     *
     * @var string
     */

    protected $table = 'CQX_OrdenesOperatorias';

    /**
     *  Deshabilitamos el autoincremental
     */

    public $incrementing = false;

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'IdOrdenOperatoria';

    const CREATED_AT = 'FechaReg';
    const UPDATED_AT = 'FechaEdi';

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'IdOrdenOperatoria',
        'IdPaciente',
        'IdMedico',
        'IdGravedad',
        'IdDiagnostico',
        'IdServicio',
        'Admitido',
        'FechaEstimadaQX',
        'Observacion',
        'NroOrdenOperatoria',
        'EstadoReg',
        'IdUsuario'
    ];
}
