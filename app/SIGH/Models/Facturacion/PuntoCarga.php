<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Servicio;

class PuntoCarga extends ModelSIGH {

    protected $table = 'FactPuntosCarga';

    protected $primaryKey = 'IdPuntoCarga';

    const CONSUMO_EN_SERVICIO = 1;
    const ADMISION_CE = 6;
    const ADMISION_EMER = 10;
    const SERVICIOS_HOSP_EMER = 8;

    protected $fillable = [
        'Descripcion',
        'TipoPunto',
        'IdUPS',
        'idServicio',
    ];

    protected $casts = [
        'IdUPS' => 'integer',
        'idServicio' => 'integer',
    ];

    public $appends = [
        'Descripcion'
    ];

    const FARMACIA = 5;

    public static function puntosRecetasProcedimientos(): array
    {
        return [
            'rayos' => 21,
            'ecografiaO' => 23,
            'ecografiaG' => 20,
            'tomografia' => 22,
            'anatomia' => 3,
            'patologia' => 2,
            'banco' => 11,
            'procedimiento' => 2040,
        ];
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdPuntoCarga,
                'text'  => $item->Descripcion
            ];
        });
    }

    public function scopeRecetasProcedimientos($query)
    {
        return $query->whereIn('IdPuntoCarga', array_values(self::puntosRecetasProcedimientos()) );
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'idServicio', 'IdServicio');
    }

    public function catalogoPaquetes()
    {
        return $this->hasMany(CatalogoPaquete::class, 'IdPuntoCarga', 'IdPuntoCarga');
    }

    public function getDescripcionAttribute()
    {
        return trim($this->attributes['Descripcion']);
    }
}
