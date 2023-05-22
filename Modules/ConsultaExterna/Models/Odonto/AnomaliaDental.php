<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;

class AnomaliaDental extends Model
{

    protected $table = "ce_odont_tipos_anomalias_dentales";

    protected $fillable = [
        "nombre",
        "estado"
    ];
}
