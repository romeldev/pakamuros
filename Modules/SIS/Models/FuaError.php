<?php

namespace Modules\SIS\Models;

use App\Models\ModelSISPRO;
use Awobaz\Compoships\Compoships;

class FuaError extends ModelSISPRO {

    use Compoships;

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
