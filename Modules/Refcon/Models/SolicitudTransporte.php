<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class SolicitudTransporte extends ModelBase {

    protected $table = 'RefSolicitudesTransportes';

    protected $primaryKey = 'IdSolicitudTransporte';

    public $timestamps = false;

    protected $fillable = [
        'IdSolicitud',
        'IdTipoTransporte',
    ];

    protected $casts = [
        'IdSolicitud' => 'integer',
        'IdTipoTransporte' => 'integer',
    ];
}

