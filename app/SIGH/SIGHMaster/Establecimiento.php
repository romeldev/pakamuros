<?php

namespace App\SIGH\SIGHMaster;

use App\Models\ModelSIGH;

class Establecimiento extends ModelSIGH {

    protected $table = 'Establecimientos';

    protected $primaryKey = 'IdEstablecimiento';

    protected $fillable = [
        'Codigo',
        'Nombre',
        'IdDistrito',
        'IdTipo',
    ];

    protected $casts = [
        'IdDistrito' => 'integer',
        'IdTipo ' => 'integer',
    ];

    public function distrito()
    {
        return $this->belongsTo(Distrito::class, 'IdDistrito', 'IdDistrito');
    }
}