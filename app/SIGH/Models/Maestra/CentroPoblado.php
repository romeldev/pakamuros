<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CentroPoblado extends ModelSIGH {

    protected $table = 'CentrosPoblados';
    protected $primaryKey = 'IdCentroPoblado';

    protected $fillable = [
        'Nombre',
        'IdDistrito',
    ];

    public function distrito(): BelongsTo
    {
        return $this->belongsTo(Distrito::class, 'IdDistrito', 'IdDistrito');
    }
}
