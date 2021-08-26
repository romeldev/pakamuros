<?php

namespace App\Models\Farmacia;

use Illuminate\Database\Eloquent\Model;

class FarmAlmacen extends Model
{
    protected $primaryKey   = "idAlmacen";
    protected $connection   = "sqlsrv_sigh";
    protected $table = 'farmAlmacen';
    public $incrementing = false;
}
