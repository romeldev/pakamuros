<?php

namespace App\Models\Authorization;

use Illuminate\Database\Eloquent\Model;

class TipoCargo extends Model
{
    public $timestamps = false;
    protected $table = 'TiposCargo';
    protected $primaryKey = 'idTipoCargo';
    protected $connection = 'sqlsrv_sigh';

    protected $fillable = [
        'Cargo',
    ];
}
