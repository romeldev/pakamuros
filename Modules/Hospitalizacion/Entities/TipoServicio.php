<?php

namespace Modules\Hospitalizacion\Entities;

use Illuminate\Database\Eloquent\Model;

class TipoServicio extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "TiposServicio";
    protected $primaryKey = "IdTipoServicio";
    public $timestamps = false;
    public $incrementing = true;
    protected $fillable = [
        "Descripcion",
        "Abreviatura",
        "Color",
    ];
}
