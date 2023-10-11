<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\Admision\TipoEdad;
use App\Models\Atencion;
use App\Models\ModelBase;
use App\Models\Paciente;

class SOPProgramacion extends ModelBase
{
    protected $table = 'cqx_sop_programaciones';

    protected $fillable = [
        "sala",
        "cab_id",
        "solicitud_id",
        "estado_id",
        "turno_id",
        "orden",
        "paciente_id",
        "hc",
        "atencion_id",
        "cuenta_id",
        "edad",
        "tipo_edad_id",
        "tiempo",
    ];

    public $casts = [
        "sala"          => "integer",
        "cab_id"        => "integer",
        "solicitud_id"  => "integer",
        "estado_id"     => "integer",
        "turno_id"      => "integer",
        "orden"         => "integer",
        "paciente_id"   => "integer",
        "hc"            => "integer",
        "atencion_id"   => "integer",
        "cuenta_id"     => "integer",
        "edad"          => "integer",
        "tipo_edad_id"  => "integer",
    ];

    public function setTiempoAttribute($value)
    {
        $time = explode(':', $value);
        $hours = $time[0];
        $minutes = isset($time[1]) ? $time[1] : 0;
        $this->attributes['tiempo'] = ($hours * 60) + ($minutes);
    }

    public function getTiempoAttribute($value)
    {
        $hours = floor($value / 60);
        $minutes = $value % 60;
        return sprintf('%02d:%02d', $hours, $minutes);
    }

    public function cab()
    {
        return $this->belongsTo(SOPProgramacionCab::class, 'cab_id');
    }

    public function estado()
    {
        return $this->belongsTo(SOPPEstado::class, 'estado_id');
    }

    public function turno()
    {
        return $this->belongsTo(Turno::class, 'turno_id');
    }

    public function tipoEdad()
    {
        return $this->belongsTo(TipoEdad::class, 'tipo_edad_id');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public function atencion(){
        return $this->belongsTo(Atencion::class, 'atencion_id');
    }
}
