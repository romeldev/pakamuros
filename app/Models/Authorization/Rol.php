<?php

namespace App\Models\Authorization;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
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

    protected $table = 'Roles';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'IdRol';

    /**
     * Nombre de conexion del modelo.
     *
     * @var string
     */
    protected $connection = 'sqlsrv_sigh';

    public function items()
    {
        return $this->belongsToMany(ListItem::class, 'RolesItems', 'IdRol', 'IdListItem');
    }
}
