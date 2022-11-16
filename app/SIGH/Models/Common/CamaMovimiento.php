<?php

namespace App\SIGH\SIGHModels\Common;

use App\Models\ModelSIGH;

class CamaMovimiento extends ModelSIGH {

    protected $table = 'camasMovimientos';

    protected $primaryKey = 'idMovimiento';

    protected $fillable = [
        'idCama',
        'idServicio',
        'FechaIngreso',
        'FechaSalida',
    ];

    protected $casts = [
        'idCama' => 'integer',
        'idServicio' => 'integer',
        'FechaIngreso' => 'datetime',
        'FechaSalida' => 'datetime',
    ];

    public function servicio()
    {
        return $this->belongsTo(servicio::class, 'idServicio', 'IdServicio');
    }

    public function cama()
    {
        return $this->belongsTo(Cama::class, 'idCama', 'IdCama');
    }
}
