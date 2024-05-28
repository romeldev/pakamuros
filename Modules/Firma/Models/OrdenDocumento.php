<?php

namespace Modules\Firma\Models;

use App\Models\ModelBase;

class OrdenDocumento extends ModelBase {

    protected $table = 'FirmaOrdenesDocumentos';

    protected $primaryKey = null;

    public $timestamps = false;

    protected $fillable = [
        'IdOrden',
        'IdDocumento',
    ];

    protected $casts = [
        'IdOrden' => 'integer',
        'IdDocumento' => 'integer',
    ];

}
