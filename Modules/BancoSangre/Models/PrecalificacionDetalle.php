<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PrecalificacionDetalle extends Model
{

    protected $table = "bs_precalificacion_detalles";
    protected $dateFormat = "d-m-Y H:i:s";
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
