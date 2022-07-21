<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;

class ExamenPreDonacion extends Model
{

    protected $table = "bs_examenes_pre_donacion";

    protected $fillable = [
        "solicitud_id",
        "tomo_prueba_id",
        "gruposanguineo_id",
        "titulacion",
        "score",
        "fenotipo_id",
    ];
}
