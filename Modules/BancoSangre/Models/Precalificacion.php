<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Precalificacion extends Model
{

    protected $table = "bs_precalificaciones";

    protected $fillable = [
        "precalifica",
        "estado"
    ];

}
