<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;

class CondicionDiente extends Model
{
    protected $table = "ce_odont_condicion_diente";
    public $timestamps = false;

    protected $fillable = [
        "evaluacion_id",
        "diente_id",
        "seccion_id",
        "condicion_id",
        "estado"
    ];

    protected $casts = [
        "estado" => "boolean"
    ];

    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class);
    }

    public function diente()
    {
        return $this->belongsTo(Diente::class);
    }

    public function seccion()
    {
        return $this->belongsTo(TipoSeccionDental::class,'seccion_id');
    }

    public function condicion()
    {
        return $this->belongsTo(Condicion::class);
    }
}
