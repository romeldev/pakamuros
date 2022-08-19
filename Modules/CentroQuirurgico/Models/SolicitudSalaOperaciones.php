<?php

namespace App\Modules\CentroQuirurgico\Models;

use Illuminate\Database\Eloquent\Model;

class SolicitudSalaOperaciones extends Model
{
    /**
     * Indica si el modelo tiene marcas de tiempo.
     *
     * @var bool
     */

    public $timestamps = false;

    /**
     * Tabla asociada con el modelo.
     *
     * @var string
     */

    protected $table = 'CQX_SolicitudesSalaOperaciones';

    /**
     *  Deshabilitamos el autoincremental
     */

    public $incrementing = false;

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'IdSolicitudSalaOperaciones';

    /**
     * Nombre de conexion del modelo.
     *
     * @var string
     */
    protected $connection = 'sqlsrv';

    const CREATED_AT = 'FechaReg';
    const UPDATED_AT = 'FechaEdi';

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'IdSolicitudSalaOperaciones',
        'Fecha',
        'IdOrdenOperatoria',
        'IdPaciente',
        'IdAtencion',
        'IdTipoFinanciamiento',
        'IdDiagnostico',
        'IdProducto',
        'TiempoOperatorio',
        'TiempoAnestesia',
        'IdMedico',
        'Hemoglobina',
        'GrupoSanguineo',
        'NecesitaTransfusion',
        'Observaciones',
        'IdUsuario',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'NecesitaTransfusion' => 'boolean',
        //'FechaTentativa' => 'datetime:d-m-Y',
    ];
}
