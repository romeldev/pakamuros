<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;
use App\SIGH\SIGHMaster\PuntoCarga;
use App\SIGH\SIGHMaster\RecetaEstado;

class Receta extends ModelSIGH {

    protected $table = 'RecetaCabecera';

    protected $primaryKey = 'idReceta';

    protected $fillable = [
        'IdPuntoCarga',
        'FechaReceta',
        'idCuentaAtencion',
        'idServicioReceta',
        'idEstado',
        'DocumentoDespacho',
        'idComprobantePago',
        'idMedicoReceta',
        'fechaVigencia',
    ];

    protected $casts = [
        'idCuentaAtencion' => 'integer',
        'idServicioReceta' => 'integer',
        'idEstado' => 'integer',
        'IdPuntoCarga' => 'integer',
        'idServicioReceta' => 'integer',
        'idEstado' => 'integer',
        'idMedicoReceta' => 'integer',
        'FechaReceta' => 'datetime',
    ];

    public static function puntos(): array
    {
        return [
            'rayos' => 21,
            'ecografiaO' => 23,
            'ecografiaG' => 20,
            'tomografia' => 22,
            'anatomia' => 3,
            'patologia' => 2,
            'banco' => 11,
            'rayos' => 21,
        ];
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'idServicioReceta', 'IdServicio');
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'idMedicoReceta', 'IdMedico');
    }

    public function estado()
    {
        return $this->belongsTo(RecetaEstado::class, 'idEstado', 'idEstado');
    }

    public function puntoCarga()
    {
        return $this->belongsTo(PuntoCarga::class, 'IdPuntoCarga', 'IdPuntoCarga');
    }

    public function detalles()
    {
        return $this->hasMany(RecetaDetalle::class, 'idReceta', 'idReceta');
    }


}
