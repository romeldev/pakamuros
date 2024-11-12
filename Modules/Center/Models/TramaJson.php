<?php

namespace Modules\Center\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;

class TramaJson extends ModelBase
{
    protected $table = 'SISJAEN.dbo.TramasJson';

    protected $primaryKey = 'IdAtencion';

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
        'IdEstado',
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
        'IdEstado' => 'integer',
        'ResCodigo' => 'string',
        'FechaEnvio' => 'datetime:Y-m-d H:i:s',
        'FechaRegistro' => 'datetime:Y-m-d H:i:s',
        'FechaActualiza' => 'datetime:Y-m-d H:i:s',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdRegistro', 'IdAtencion');
    }


    public static function estados()
    {
        return collect([
            [ 'IdEstado' => null, 'Nombre' => 'No Procesado', 'Color' => '#90A4AE' ],
            [ 'IdEstado' => self::ESTADO_REGISTRADO, 'Nombre' => 'Registrado', 'Color' => '#29B6F6' ],
            [ 'IdEstado' => self::ESTADO_PROCESANDO, 'Nombre' => 'Procesando', 'Color' => '#FFA726' ],
            [ 'IdEstado' => self::ESTADO_COMPLETADO, 'Nombre' => 'Completado', 'Color' => '#66BB6A' ],
            [ 'IdEstado' => self::ESTADO_FALLIDO, 'Nombre' => 'Fallido', 'Color' => '#EF5350' ],
        ]);
    }

    public function getEstadoAttribute()
    {
        $estado = self::estados()->firstWhere('IdEstado', $this->IdEstado);

        return $estado;
    }
}
