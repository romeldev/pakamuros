<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;

class Documento extends ModelSIGH
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "CajaNroDocumento";
    public $incrementing    = false;
    protected $primaryKey   = null;


    protected $casts = [
        'IdCaja' => 'integer',
        'IdTipoComprobante' => 'integer',
        'NroSerie' => 'string',
        'NroDocumento' => 'integer',
    ];

    public function caja(){
        return $this->belongsTo(Caja::class,'IdCaja');
    }

    public function tipoComprobante(){
        return $this->belongsTo(CajaTipoComprobante::class,'IdTipoComprobante');
    }

    public function scopeDisplaySeries($query){
        return $query->select('NroSerie')->groupBy('NroSerie')
        ->orderBy('NroSerie','asc')
        ->pluck('NroSerie');
    }
}
