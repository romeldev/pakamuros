<?php

namespace Modules\Repositorio\Models;

use App\Models\ModelSIGH;

class FhirSync extends ModelSIGH
{
    public $table = 'FhirSyncs';

    public $timestamps = true;

    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_SUCCESS = 'success';
    public const STATUS_FAILED = 'failed';

    public function getDateFormat()
    {
        return env('DEV_EXT_DATETIME_FORMAT', 'd-m-Y H:i:s.v');
    }

    protected $fillable = [
        'res_type',        // 'Patient', 'Encounter', 'Bundle:IPS'
        'res_id',
        'entity_type',          // 'paciente', 'atencion'
        'entity_id',
        'status',
        'error',
        'last_attempt_at',
        'res_version_id',
        'res_last_modified',
        'server_id',
    ];

    protected $casts = [
        'last_attempt_at' => 'datetime',
        'res_last_modified' => 'datetime',
        'res_version_id' => 'integer',
        'server_id' => 'integer',
    ];

    public function FhirServer()
    {
        return $this->belongsTo(FhirServer::class, 'server_id');
    }
}
