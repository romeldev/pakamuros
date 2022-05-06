<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Especialista extends Model
{

    protected $table = "bs_especialistas";

    protected $fillable = [
        "idEspecialistaGalenhos"
    ];

}
