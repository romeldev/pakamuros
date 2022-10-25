<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medico extends Model
{
    public $timestamps = false;
    protected $table = 'Medicos';
    protected $primaryKey = 'IdMedico';
    protected $connection = 'sqlsrv_sigh';

    public function empleado()
    {
        return $this->belongsTo('App\User','IdEmpleado','IdEmpleado');
    }
}
