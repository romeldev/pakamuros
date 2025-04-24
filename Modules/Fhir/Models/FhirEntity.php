<?php

namespace Modules\Fhir\Models;

use App\Models\ModelSIGH;

class FhirEntity extends ModelSIGH {

    protected $table = "fhir_entity";

    public $timestamps = true;

    const SYNC_STATUS_PENDING = 'PENDING';
    const SYNC_STATUS_PROCESSING = 'PROCESSING';
    const SYNC_STATUS_SENT = 'SENT';
    const SYNC_STATUS_ERROR = 'ERROR';

    protected $fillable = [
        'entity_type',
        'entity_id',
        'resource_type',
        'resource_id',
        'payload',
        'payload_resources',
        'checksum',
        'sync_status',
        'last_sync_id',
        'last_modified',
    ];

    protected $casts = [
        'entity_id' => 'string',
        'resource_id' => 'string',
        'payload' => 'array',
        'payload_resources' => 'array',
    ];

    public function getDateFormat()
    {
        return env('DEV_EXT_DATETIME_FORMAT', 'd-m-Y H:i:s.v');
    }
}
