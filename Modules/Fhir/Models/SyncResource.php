<?php

namespace Modules\Fhir\Models;

use App\Models\ModelBase;

class SyncResource extends ModelBase {

    protected $table = "fhir_sync_resources";

    const STATUS_PENDING = 'pending';
    const STATUS_PROCESING = 'processing';
    const STATUS_SYNCED = 'synced';
    const STATUS_ERROR = 'error';

    protected $fillable = [
        'model_type',
        'model_id',
        'resource_type',
        'resource_id',
        'payload',
        'status',
        'error',
        'synced_at',
        'deleted_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'synced_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function getDateFormat()
    {
        return env('DEV_EXT_DATETIME_FORMAT', 'd-m-Y H:i:s.v');
    }
}
