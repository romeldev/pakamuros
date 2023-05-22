<?php

namespace Modules\BancoSangre\Models;

use App\Models\ModelBase;

class PrecalificacionDetalle extends ModelBase
{

    protected $table = "bs_precalificacion_detalles";
    protected $with = ['permanencia'];

    protected $fillable = [
        "solicitud_id",
        "permanencia_id",
        "precalificacion_id",
        "fecha_habilitacion",
        "motivo",
        "tiempo"
    ];

    protected $casts = [
        "solicitud_id" => 'integer',
        "permanencia_id" => 'integer',
        "precalificacion_id" => 'integer'
    ];


    public function permanencia()
    {
        return $this->belongsTo(Permanencia::class);
    }
}
