<?php

namespace Modules\Almacen\Models;

use Illuminate\Database\Eloquent\Model;

class EstadoInventario extends Model
{
    protected $dateFormat   = 'd-m-Y H:i:s';
    public $timestamps      = false;
    protected $table        = 'alm_estados_inventario';
}
