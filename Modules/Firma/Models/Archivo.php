<?php

namespace Modules\Firma\Models;

use App\Models\ModelBase;

class Archivo extends ModelBase {

    protected $table = 'FirmaArchivos';

    protected $primaryKey = 'IdArchivo';

    public $timestamps = false;

    protected $fillable = [
        'Token',
        'Payload',
    ];

    protected $casts = [
        'Payload' => 'array',
    ];

    public function archivoDocumentos()
    {
        return $this->hasMany(ArchivoDocumento::class, 'IdArchivo','IdArchivo');
    }

    //tiene muchos documentos a travez de ArchivoDocumento
    public function documentos()
    {
        return $this->belongsToMany(Documento::class, ArchivoDocumento::class, 'IdArchivo', 'IdDocumento', 'IdArchivo', 'IdDocumento');
    }

    public function getTrama()
    {
        
    }


    public static function generaFolder()
    {
        $path = storage_path('app/firma/_folder/'.uniqid());

        if (!is_dir($path)) mkdir($path, 0777, true);

        return $path;
    }

    public static function zipPath($genera=true)
    {
        $path = storage_path('app/firma/_zip');

        if (!is_dir($path)) mkdir($path, 0777, true);

        if($genera) {
            $path .= '/'.uniqid().'.zip';
        }

        return $path;
    }
}
