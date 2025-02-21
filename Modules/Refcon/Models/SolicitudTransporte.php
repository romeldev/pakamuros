<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class SolicitudTransporte extends ModelBase {

    protected $table = 'RefSolicitudesTransportes';

    protected $primaryKey = 'IdSolicitudTransporte';

    public $timestamps = false;

    protected $fillable = [
        'IdSolicitud',
        'CodigoTipoTransporte',
    ];

    protected $casts = [
        'IdSolicitud' => 'integer',
    ];

    public function tipoTransporte()
    {
        return $this->belongsTo(TipoTransporte::class, 'CodigoTipoTransporte', 'Codigo')->withDefault();
    }
}