<?php

namespace Modules\Firma\Models;

use App\Models\ModelBase;
use App\Traits\UpdateColumn;

class Documento extends ModelBase {

    Use UpdateColumn;

    protected $table = 'FirmaDocumentos';

    protected $primaryKey = 'IdDocumento';

    public $timestamps = false;

    protected $fillable = [
        'FechaCreacion',
        'FechaActualizacion',
        'Original',
        'Firmado',
        'DocumentableId',
        'DocumentableType',
    ];

    protected $casts = [
        'FechaCreacion' => 'datetime',
        'FechaActualizacion' => 'datetime',
        // 'Original' => 'binary',
        // 'DocumentableId' => 'integer',
        // 'DocumentableType' => 'string',
    ];

    public function paquete()
    {
        return $this->belongsTo(Paquete::class, 'IdPaquete', 'IdPaquete');
    }
}
