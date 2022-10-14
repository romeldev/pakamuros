<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;

class Tratamiento extends Model
{

    protected $table = "ce_odont_tratamientos";

    protected $fillable = [
        "evaluacion_id",
        "plan_tratamiento_id",
        "motivo_atencion",
        "diagnotico_id",
        "tratamiento_id",
        "especialista_id",
    ];

    protected $casts = [
        "especialista_id" => "integer",
        "diagnotico_id" => "integer",
        "tratamiento_id" => "integer",
        "evaluacion_id" => "integer",
        "plan_tratamiento_id" => "integer",
    ];

    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class);
    }

    public function condDientesActuales()
    {
        return $this->hasMany(CondicionDiente::class, 'tratamiento_id')->with('diente', 'condicion');
    }
}
