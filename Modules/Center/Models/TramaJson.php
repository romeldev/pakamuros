<?php

namespace Modules\Center\Models;

use App\Models\ModelBase;

class TramaJson extends ModelBase
{
    protected $table = 'SISJAEN.dbo.TramasJson';

    protected $primaryKey = 'IdAtencion'; // = IdAtencion

    public $incrementing = false;

    const CREATED_AT = 'FechaRegistro';
    const UPDATED_AT = 'FechaActualiza';

    const ESTADO_REGISTRADO = 1;
    const ESTADO_PROCESANDO = 2;
    const ESTADO_COMPLETADO = 3;
    const ESTADO_FALLIDO = 4;

    protected $fillable = [
        'IdAtencion',
        'IdCentral',
        'ReqData',
        'ResData',
        'Estado',
        'ResCodigo',
        'FechaEnvio',
        'FechaRegistro',
        'FechaActualiza',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdCentral' => 'string',
        'ReqData' => 'array',
        'ResData' => 'array',
        'Estado' => 'integer',
        'ResCodigo' => 'string',
        'FechaEnvio' => 'datetime:Y-m-d H:i:s',
        'FechaRegistro' => 'datetime:Y-m-d H:i:s',
        'FechaActualiza' => 'datetime:Y-m-d H:i:s',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdRegistro', 'IdAtencion');
    }
}
