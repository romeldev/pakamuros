<?php

namespace App\Models\Mantenimiento;

use Illuminate\Database\Eloquent\Model;

class ServicioConvenio extends Model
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

    protected $table = 'a_serviciosconvenio';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = null;
    public $incrementing = false;

    /**
     * Nombre de conexion del modelo.
     *
     * @var string
     */
    protected $connection = 'sqlsrv_sigh_sis';

    protected $fillable = [
        'src_IdRCC',
        'src_IdRegla',
        'src_IdEstado'
    ];
}
