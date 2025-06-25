<?php

namespace Modules\Procedimiento\Models;

use App\Models\ModelBase;

class AtencionProcedimientosDatosAdicionales extends ModelBase {

    protected $table = 'SISJAEN.dbo.SolicitudProcedimientos';

    protected $primaryKey = 'IdSolicitudProcedimento';
    public $timestamps = false;


    protected $fillable = [
        'IdAtencion',
        'DescripcionMotivo',
        'DescripcionProcedimiento',
        'DescripcionResultado',
        'Recomendaciones',
    ];


}