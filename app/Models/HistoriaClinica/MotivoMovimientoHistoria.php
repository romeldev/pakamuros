<?php

namespace App\Models\HistoriaClinica;

use Illuminate\Database\Eloquent\Model;

class MotivoMovimientoHistoria extends Model
{
    public $timestamps = false;
    protected $table = 'MotivosMovimientoHistoria';
    protected $primaryKey = 'IdMotivo';
    protected $connection = 'sqlsrv_sigh';
}
