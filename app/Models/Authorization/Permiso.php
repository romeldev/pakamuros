<?php

namespace App\Models\Authorization;

use Illuminate\Database\Eloquent\Model;

class Permiso extends Model
{
    public $timestamps = false;
    protected $table = 'Permisos';
    protected $primaryKey = 'IdPermiso';
    protected $connection = 'sqlsrv_sigh';

    protected $fillable = [
        'IdPermiso',
        'Descripcion',
        'Modulo',
    ];
}
