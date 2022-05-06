<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UtilizaCatalogo extends Model
{

    protected $table = "bs_utiliza_catalogos";

    protected $fillable = [
        "catalogo",
        "estado"
    ];

}
