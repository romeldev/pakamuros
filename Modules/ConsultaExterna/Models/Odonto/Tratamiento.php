<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;

class Tratamiento extends Model
{

    protected $table = "ce_odont_tratamientos";

    protected $fillable = [
        "nombre",
        "estado"
    ];
}
