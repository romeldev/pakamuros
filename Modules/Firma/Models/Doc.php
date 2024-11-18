<?php

namespace Modules\Firma\Models;

class Doc extends BaseModel
{
    protected $table = 'docs';

    protected $primaryKey = 'IdDoc';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'TipoReporte',
        'IdReporte',
        'Original',
        'Firmado',
        'Config',
    ];

    protected $casts = [
        'TipoReporte' => 'string',
        'IdReporte' => 'string',
        'Original' => 'string',
        'Firmado' => 'string',
        'Config' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($doc) {
            $doc->IdDoc = strtoupper(\Str::uuid()->toString());
        });
    }
}
