<?php

namespace App\Models\Mantenimiento;

use Illuminate\Database\Eloquent\Model;

class ADetalleReglaConvenio extends Model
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

    protected $table = 'a_detallereglasconvenio';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'rcc_IdRCC';

    /**
     * Nombre de conexion del modelo.
     *
     * @var string
     */
    protected $connection = 'sqlsrv_sigh_sis';
    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'ser_IdServicio',
        'ser_CodSer',
        'ser_Descripcion',
        'ser_IdTipoServicio',
        'ser_Uci',
        'ser_Hosp',
        'ser_IdEstado',
    ];
}
