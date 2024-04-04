<?php

namespace Modules\Firma\Models;

use App\Models\ModelDOC;

class Documento extends ModelDOC {

    protected $table = 'Documentos';

    protected $primaryKey = 'IdDocumento';

    public $timestamps = false;

    protected $fillable = [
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

    // documentable
    public function documentable()
    {
        return $this->morphTo(null, 'DocumentableType', 'DocumentableId');
    }

    public function getTieneFirmasAttribute()
    {
        return !!$this->Firmado;
    }
    
}
