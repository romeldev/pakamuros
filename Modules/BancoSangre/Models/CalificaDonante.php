<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CalificaDonante extends Model
{
    protected $table = "bs_califica_donantes";

    protected $fillable = [
        "calificacion",
        "estado"
    ];
}
