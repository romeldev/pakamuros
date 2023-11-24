<?php

namespace Modules\Programas\Models;

use App\Models\ModelBase;

class Variable extends ModelBase {

    protected $table = 'pro_variables';

    protected $primaryKey = 'IdVariable';

    public $timestamps = false;

    protected $fillable = [
        'IdPrograma',
        'grupo',
        'nombre',
        'descripcion',
    ];

    protected $casts = [
        'IdPrograma' => 'integer',
    ];
}
