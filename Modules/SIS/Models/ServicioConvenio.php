<?php

namespace Modules\SIS\Models;

use Illuminate\Database\Eloquent\Model;

class ServicioConvenio extends Model
{
    public $timestamps = false;
    protected $table = 'a_serviciosconvenio';
    protected $primaryKey = null;
    public $incrementing = false;
    protected $connection = 'sqlsrv_sigh_sis';

    protected $fillable = [
        'src_IdRCC',
        'src_IdRegla',
        'src_IdEstado'
    ];

    public function ADetalleReglaConvenio(){
        return $this->hasMany(ADetalleReglaConvenio::class,'src_IdRCC','rcc_IdRCC');
    }
}
