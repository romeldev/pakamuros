<?php

namespace App\Models\Mantenimiento;

use Illuminate\Database\Eloquent\Model;

class ARC01 extends Model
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

    protected $table = 'a_rc01';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'rc01_IdRegla';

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
        'rc01_IdRegla',
        'rc01_IdRM',
        'rc01_IdServicio',
        'rc01_IdComponente',
        'rc01_IdCondicion',
        'rc01_IdSexo',
        'rc01_EdadMin',
        'rc01_IdTipoEdadMin',
        'rc01_EdadMax',
        'rc01_IdTipoEdadMax',
        'rc01_IdEstado'
    ];

    public function detallesReglasConvenio()
    {
        return $this->belongsToMany('App\Models\Mantenimiento\ADetalleReglaConvenio','src_IdRegla','src_IdRCC','src_IdRCC','rcc_IdRCC');
    }
}
