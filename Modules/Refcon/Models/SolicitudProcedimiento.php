<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Facturacion\CatalogoServicio;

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


    public function procedimiento(){
        return $this->hasOne(CatalogoServicio::class, 'Codigo', 'Codigo');
    }
}

