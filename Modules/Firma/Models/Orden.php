<?php

namespace Modules\Firma\Models;

use App\Models\ModelBase;
use Ramsey\Uuid\Uuid;

class Orden extends ModelBase {

    protected $table = 'FirmaOrdenes';

    protected $primaryKey = 'IdOrden';

    public $timestamps = false;

    protected $fillable = [
        'IdUsuario',
        'FechaCreacion',
        'Info',
        'Uuid',
    ];

    protected $casts = [
        'IdUsuario' => 'integer',
        'Info' => 'array',
        'FechaCreacion' => 'datetime',
    ];

    public static function generar($IdUsuario, $IdDocumentos = [])
    {
        $info = [
            'IdDocumentos' => $IdDocumentos,
        ];

        $orden = new self();
        $orden->IdUsuario = $IdUsuario;
        $orden->FechaCreacion = now();
        $orden->Info = $info;
        $orden->Uuid = Uuid::uuid4()->toString();
        $orden->save();
        return $orden;
    }

    public static function findByUuid($uuid)
    {
        return self::where('Uuid', $uuid)->first();
    }

    public static function zipPath($genera=true)
    {
        $path = storage_path('app/firma/_zip');

        if (!is_dir($path)) mkdir($path, 0777, true);

        if($genera) {
            // $path .= '/'.uniqid().'.zip';
            $path .= '/'.uniqid().'.7z';
        }

        return $path;
    }
}
