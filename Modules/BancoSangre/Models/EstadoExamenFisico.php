<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EstadoExamenFisico extends Model
{

    protected $table = "bs_estados_examen_fisico";

    protected $fillable = [
        "examen",
        "estado"
    ];

}
