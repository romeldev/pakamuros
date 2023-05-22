<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SignosVitales extends Model
{

    protected $table = "bs_signos_vitales";

    protected $fillable = [
        "signoVital",
        "abreviatura",
        "nValores",
        "unidadPresValor",
        "estado"
    ];
}
