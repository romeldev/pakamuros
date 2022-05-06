<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RespuestaVF extends Model
{

    protected $table = "bs_respuestas_vf";

    protected $fillable = [
        "respuesta",
        "estado"
    ];
}
