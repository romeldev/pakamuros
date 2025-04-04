<?php

namespace Modules\Log\Models;

use App\Models\ModelBase;
use Carbon\Carbon;
use Modules\Log\Events\NewExternalRequestApi;

class ExternalApiStat extends ModelBase {

    public $timestamps = false;

    protected $fillable = [
        'service_name',
        'query_type',
        'document_number',
        'search_params',
        'was_successful',
        'response_code',
        'error_message',
        'requested_at',
    ];

    protected $casts = [
        'search_params' => 'array',
        'was_successful' => 'boolean',
        'requested_at' => 'datetime',
    ];

    public function getDateFormat()
    {
        return env('DEV_EXT_DATETIME_FORMAT', 'd-m-Y H:i:s.v');
    }

    protected static function booted()
    {
        static::created(function ($stat) {
            event(new NewExternalRequestApi($stat->toArray()));
        });
    }
}
