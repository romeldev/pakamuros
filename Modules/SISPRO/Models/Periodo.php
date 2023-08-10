<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;

class Periodo extends ModelSISPRO {

    protected $table = 'periodos';

    protected $primaryKey =  'IdPeriodo';

    public $timestamps = false;

    protected $fillable = [
        'Anio',
        'Mes',
        'FechaApertura',
        'FechaCierre',
        'IdUsuarioApertura',
        'IdUsuarioCierre',
    ];

    protected $casts = [
        'FechaApertura' => 'datetime',
        'FechaCierre' => 'datetime',
        'IdUsuarioApertura' => 'integer',
        'IdUsuarioCierre' => 'integer',
    ];

    public function getIsOpenAttribute()
    {
        return $this->FechaCierre == null;
    }

    public function getDescripcionAttribute()
    {
        return $this->Anio . ' - ' . $this->Mes;
    }

    public static function current()
    {
        return static::query()
            ->whereNull('FechaCierre')
            ->first();
    }
}
