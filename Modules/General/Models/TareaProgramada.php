<?php

namespace Modules\General\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;

class TareaProgramada extends ModelBase {

    protected $table = 'TareasProgramadas';
    protected $primaryKey = 'IdTareaProgramada';
    const DIAS = [
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
        7 => 'Domingo',
    ];

    protected $fillable = [
        'Class',
        'DiaEjecucion',
        'TiempoEjecucion',
        'Output',
        'UltimaEjecucion',
        'IdEmpleado'
    ];

    protected $casts = [
        'DiaEjecucion' => 'integer',
        'UltimaEjecucion' => 'datetime',
        'IdEmpleado' => 'integer',
    ];

    public function detalles() {
        return $this->hasMany(TareaProgramadaDetalle::class, 'IdTareaProgramada');
    }

    public function getDiaEjecucionTextoAttribute() {
        return self::DIAS[$this->DiaEjecucion] ?? null;
    }
    public function usuario()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado');
    }
}
