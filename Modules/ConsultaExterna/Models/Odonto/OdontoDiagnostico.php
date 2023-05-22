<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use App\Models\Diagnostico;
use Illuminate\Database\Eloquent\Model;

class OdontoDiagnostico extends Model
{

    protected $table = "ce_odont_diagnosticos";
    public $timestamps = false;

    protected $fillable = [
        "tratamiento_id",
        "evaluacion_id",
        "diagnostico_id",
        "clasificacion_id"
    ];

    public $casts = [
        "tratamiento_id" => "integer",
        "evaluacion_id" => "integer",
        "diagnostico_id" => "integer",
        "clasificacion_id" => "integer"
    ];

    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class, 'evaluacion_id');
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'diagnostico_id','IdDiagnostico');
    }
}
