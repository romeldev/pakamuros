<?php

namespace App\Models;

use App\Models\Sis\SeguroSis;
use Illuminate\Database\Eloquent\Model;

class AtencionDatosAdicionales extends Model
{
    public $timestamps = false;
    protected $table = 'AtencionesDatosAdicionales';
    protected $primaryKey = 'idAtencion';
    protected $connection = 'sqlsrv_sigh';

    public function SeguroSis()
    {
        return $this->HasOne(SeguroSis::class, 'idNumReg', 'IdSiaSis');
    }
}
