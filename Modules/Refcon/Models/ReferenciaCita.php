<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class ReferenciaCita extends ModelBase {

    protected $table = 'RefReferenciasCitas';

    protected $primaryKey = 'IdReferenciaCita';

    public $timestamps = false;

    protected $fillable = [
        'IdReferencia',
        'ResumenAnamnesis',
        'ResumenExamenFisico',
        'Temperatura',
        'Peso',
        'Talla',
        'Presion',
        'FrecuenciaCardiaca',
        'FrecuenciaRespiratoria',
    ];

    protected $casts = [
        'IdReferencia' => 'integer',
    ];

    public function getPresionSistolicaAttribute()
    {
        $parts = explode('/', $this->Presion);
        return $parts[0] ?? null;
    }

    public function getPresionDiastolicaAttribute()
    {
        $parts = explode('/', $this->Presion);
        return $parts[1] ?? null;
    }
}

