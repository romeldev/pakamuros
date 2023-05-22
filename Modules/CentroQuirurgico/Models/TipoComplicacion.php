<?php

namespace Modules\CentroQuirurgico\Models;

use Illuminate\Database\Eloquent\Model;

class TipoComplicacion extends Model
{
    protected $table = 'cqx_complicaciones';
    protected $fillable = [
        "descripcion"
    ];
}
