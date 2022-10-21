<?php

namespace App\Models\HistoriaClinica;

use Illuminate\Database\Eloquent\Model;

class HistoriaClinica extends Model
{
    public $timestamps = false;

    protected $table = 'HistoriasClinicas';

    protected $primaryKey = 'NroHistoriaClinica';

    protected $connection = 'sqlsrv_sigh';

}
