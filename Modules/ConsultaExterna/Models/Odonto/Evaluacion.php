<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;

class Evaluacion extends Model
{

    protected $table = "ce_odont_evaluaciones";

    protected $fillable = [
        'atencion_id',
        'paciente_id',
        'paciente_hc',
        'etapa_vida_id',
        'fecha_estimada_parto',
        'cpn',
        'edad_gestacional',
        'especialista_id',
    ];
}
