<?php

namespace Modules\SIS\Models;

use App\Models\ModelSISPRO;

class FuaError extends ModelSISPRO {

    protected $table = 'fua_errors';

    protected $primaryKey =  'IdFuaError';

    public $timestamps = false;

    protected $fillable = [
        'IdFua',
        'IdPackage',
        'IdPackageProcess',
        'Observations',
        'Errors',
    ];

    protected $casts = [
        'IdFua' => 'integer',
        'IdPackage' => 'integer',
        'IdPackageProcess' => 'integer',
        'Observations' => 'array',
        'Errors' => 'array',
    ];

}
