<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use Modules\Refcon\Models\Maestro\CatalogoServicio;

class SolicitudProcedimiento extends ModelBase {

    protected $table = 'RefSolicitudesProcedimientos';

    protected $primaryKey = 'IdSolicitudProcedimiento';

    public $timestamps = false;

    protected $fillable = [
        'IdSolicitud',
        'Codigo',
        'Grupo',
    ];

    protected $casts = [
        'IdSolicitud' => 'integer',
    ];

    public function servicio()
    {
        return $this->hasOne(CatalogoServicio::class, 'Codigo', 'Codigo')->withDefault();
    }
}

