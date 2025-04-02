<?php

namespace Modules\SIS\Models;

use Illuminate\Database\Eloquent\Model;

class ADetalleReglaConvenio extends Model
{
    public $timestamps = false;
    protected $table = 'a_detallereglasconvenio';
    protected $primaryKey = 'rcc_IdRCC';
    protected $connection = 'sqlsrv_sigh_sis';

    protected $fillable = [
        'rcc_IdRCC',
        'rcc_IdConvenio',
        'rcc_IdRC',
        'rcc_IdEstado',
    ];
}
