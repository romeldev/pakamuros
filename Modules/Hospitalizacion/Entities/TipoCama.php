<?php

namespace Modules\Hospitalizacion\Entities;

use Illuminate\Database\Eloquent\Model;

class TipoCama extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "TiposCama";
    protected $primaryKey = "IdTipoCama";
    public $timestamps = false;
    public $incrementing = true;
    protected $fillable = [
        "Descripcion"
    ];
}
