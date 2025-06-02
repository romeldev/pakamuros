<?php

namespace Modules\Repositorio\Models;

use App\Models\ModelSIGH;

class FhirServer extends ModelSIGH
{
    public $table = 'FhirServers';

    public $timestamps = true;

    protected $fillable = [
        'name',
        'base_url',
        'auth_token',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];
}
