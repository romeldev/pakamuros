<?php

namespace Modules\Firma\Models;

use App\Models\ModelDOC;
use Illuminate\Support\Facades\Crypt;

class Documento extends ModelDOC {

    protected $table = 'Documentos';

    protected $primaryKey = 'IdDocumento';

    public $timestamps = false;

    protected $fillable = [
        'Uuid',
        'FechaCreacion',
        'FechaActualizacion',
        'Original',
        'Firmado',
        'DocumentableId',
        'DocumentableType',
        'Config',
    ];

    protected $casts = [
        'FechaCreacion' => 'datetime',
        'FechaActualizacion' => 'datetime',
        'Config' => 'array',
    ];

    public static function findByUuid($uuid)
    {
        return self::where('Uuid', $uuid)->firstOrFail();
    }

    // documentable
    public function documentable()
    {
        return $this->morphTo(null, 'DocumentableType', 'DocumentableId');
    }

    public function getTieneFirmasAttribute()
    {
        return !!$this->Firmado;
    }

    // Tipo: inline, download, 
    public function content($tipo=null)
    {
        $title = 'documento-'.$this->IdDocumento.'.pdf';

        $file = $this->Firmado?? $this->Original;

        $contents = base64_decode($file);

        if($tipo==='inline') {
            return response($contents)->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="'.$title.'"')
            ;
        }else if($tipo==='download') {
            return response()->streamDownload(function() {
                echo $contents;
            }, $title);
        }else {
            return $contents;
        }
    }
    
}
