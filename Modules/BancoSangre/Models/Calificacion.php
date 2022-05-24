<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Calificacion extends Model
{

    protected $table = "bs_calificaciones";

    protected $fillable = [
        "precalifica",
        "estado"
    ];

}
