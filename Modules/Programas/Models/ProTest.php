<?php

namespace Modules\Programas\Models;

use App\Models\ModelBase;

class ProTest extends ModelBase {

    protected $table = 'pro_test';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'Apellidos',
        'Nombres',
        'NroDocumento',
        'TipoDocumento',
    ];

    protected $casts = [
        'TipoDocumento' => 'array',
    ];
}
