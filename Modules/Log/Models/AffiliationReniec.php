<?php

namespace Modules\Log\Models;

use App\Models\ModelBase;

class AffiliationReniec extends ModelBase {

    public $table = 'SISJAEN.dbo.affiliation_reniec';

    protected $fillable = [
        'patient_id',
        'number',
        'fullname',
        'status',
        'error',
        'data',
    ];

    protected $casts = [
        'patient_id' => 'integer',
        'status' => 'boolean',
        'data' => 'array',
    ];
}
