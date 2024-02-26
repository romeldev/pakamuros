<?php

namespace Modules\Firma\Models;

use App\Models\ModelBase;

class ArchivoDocumento extends ModelBase {

    protected $table = 'FirmaArchivosDocumentos';

    protected $primaryKey = 'IdArchivoDocumento';

    public $timestamps = false;

    protected $fillable = [
        'IdArchivo',
        'IdDocumento',
    ];

    protected $casts = [
        'IdArchivo' => 'integer',
        'IdDocumento' => 'integer',
    ];

    public function archivo()
    {
        return $this->belongsTo(Archivo::class, 'IdArchivo','IdArchivo');
    }

    public function documento()
    {
        return $this->belongsTo(Documento::class, 'IdDocumento','IdDocumento');
    }
}
