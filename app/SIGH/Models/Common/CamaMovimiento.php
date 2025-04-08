<?php

namespace App\SIGH\Models\Common;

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
        return $this->belongsTo(Servicio::class, 'idServicio', 'IdServicio');
    }

    public function cama()
    {
        return $this->belongsTo(Cama::class, 'idCama', 'IdCama');
    }

    public static function saveMovimiento(Cama $cama, $tipo = 'O'){
        //dd($cama->IdCama);
        CamaMovimiento::create(
            [
                'idCama' => $cama->IdCama,
                'idServicio' => $cama->IdServicioUbicacionActual,
                'FechaIngreso' => $tipo == 'O' ? now() : null,
                'FechaSalida'  => $tipo == 'D' ? now() : null,
            ]
            
        );

    }
}
