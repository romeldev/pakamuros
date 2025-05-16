<?php

namespace Modules\SIS\Models;

use App\Models\ModelSISPRO;

class PackageProcess extends ModelSISPRO {

    protected $table = 'package_process';

    protected $primaryKey =  'IdPackageProcess';

    public $timestamps = false;

    protected $fillable = [
        'IdPackage',
        'SendAt',
        'SendResponse',
        'SendStatus',
        'CheckAt',
        'CheckResponse',
        'CheckStatus',
        'Finished',
    ];

    protected $casts = [
        'IdPackage' => 'integer',
        'SentAt' => 'datetime',
        'SentResponse' => 'array',
        'SentStatus' => 'string',
        'SendStatus' => 'string',
        'CheckAt' => 'datetime',
        'CheckResponse' => 'array',
        'CheckStatus' => 'string',
        'Finished' => 'boolean',
    ];

}
