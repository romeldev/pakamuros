<?php

namespace App\SIGH\SIGHCommon;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CentroPoblado extends ModelSIGH {

    protected $table = 'CentrosPoblados';
    protected $primaryKey = 'IdCentroPoblado';

    protected $fillable = [
        'IdCentroPoblado',
        'Nombre',
        'IdDistrito',
    ];

    public function distrito(): BelongsTo
    {
        return $this->belongsTo(Distrito::class, 'IdDistrito', 'IdDistrito');
    }
}