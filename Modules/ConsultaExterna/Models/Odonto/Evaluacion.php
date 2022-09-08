<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;

class Evaluacion extends Model
{

    protected $table = "ce_odont_evaluaciones";

    protected $fillable = [
        "nombre",
        "estado"
    ];
}
