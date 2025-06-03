<?php

namespace Modules\Imagenologia\Models;

use App\Models\ModelBase;

class AtencionProcedimientosDatosAdicionales extends ModelBase {

    protected $table = 'SISJAEN.dbo.AtencionesProcedimientosDatosAdicionales';

    protected $primaryKey = 'IdAtencion';
    public $timestamps = false;


    protected $fillable = [
        'DescripcionMotivo',
        'DescripcionProcedimiento',
        'DescripcionResultado',
        'Recomendaciones',
    ];


}