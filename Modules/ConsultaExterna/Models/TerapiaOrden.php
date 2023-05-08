<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;

class TerapiaOrden extends ModelBase {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'ce_terapias_ordenes';

    protected $primaryKey = 'IdOrden';

    public $timestamps = false;

    const ESTADO_REGISTRADO = 1;
    const ESTADO_INICIADO = 2;
    const ESTADO_FINALIZADO = 3;
    const ESTADO_CANCELADO = 3;

    const EVOLUCION_FAVORABLE = 1;
    const EVOLUCION_ESTACIONARIO = 2;
    const EVOLUCION_DESFAVORABLE = 3;

    protected $fillable = [
        'IdPlan',
        'IdTerapia',
        'Cantidad',
        'Estado',
        'Evolucion',
        'Observacion',
    ];

    protected $casts = [
        'IdPlan' => 'integer',
        'IdTerapia' => 'integer',
        'Cantidad' => 'integer',
        'Estado' => 'integer',
        'Evolucion' => 'integer',
    ];

    public static function tiposEstados()
    {
        return collect([
            (object) [ 'value' => self::ESTADO_REGISTRADO, 'text' => 'REGISTRADO' ],
            (object) [ 'value' => self::ESTADO_INICIADO, 'text' => 'INICIADO' ],
            (object) [ 'value' => self::ESTADO_FINALIZADO, 'text' => 'REGISTRADO' ],
            (object) [ 'value' => self::ESTADO_CANCELADO, 'text' => 'CANCELADO' ],
        ]);
    }

    public static function tiposEvoluciones()
    {
        return collect([
            (object) [ 'value' => self::EVOLUCION_FAVORABLE, 'text' => 'FAVORABLE' ],
            (object) [ 'value' => self::EVOLUCION_ESTACIONARIO, 'text' => 'ESTACIONARIO' ],
            (object) [ 'value' => self::EVOLUCION_DESFAVORABLE, 'text' => 'DESFAVORABLE' ],
        ]);
    }

    public function getEstadoTextAttribute()
    {
        $item = self::tiposEstados()->firstWhere('value', $this->Estado);
        return $item? $item->text: '';
    }

    public function getEvolucionTextAttribute()
    {
        $item = self::tiposEvoluciones()->firstWhere('value', $this->Evolucion);
        return $item? $item->text: '';
    }

    public function terapiaPlan()
    {
        return $this->belongsTo(TerapiaPlan::class, 'IdPlan', 'IdPlan');
    }

    public function atencion()
    {
        return $this->hasOneThrough(
            Atencion::class,
            TerapiaPlan::class,
            'IdPlan',
            'IdAtencion',
            'IdPlan',
            'IdAtencion'
        );
    }

    public function terapia()
    {
        return $this->belongsTo(Terapia::class, 'IdTerapia', 'IdTerapia');
    }

    // public function sesiones()
    // {
    //     return $this->hasMany(TerapiaSesion::class,
    //         ['IdAtencionTerapia', 'IdTerapia'],
    //         ['IdAtencionTerapia', 'IdTerapia']
    //     );
    // }

    public function sesiones()
    {
        return $this->hasMany(TerapiaSesion::class, 'IdOrden', 'IdOrden');
    }
}

