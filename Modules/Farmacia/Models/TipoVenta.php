<?php

namespace Modules\Farmacia\Models;

use Illuminate\Database\Eloquent\Model;

class TipoReceta extends Model
{
    protected $primaryKey   = "idTipoReceta";
    protected $table = 'farmTipoReceta';
}
