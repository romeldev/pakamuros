<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;

class ExamenPreDonacion extends Model
{

    protected $dateFormat = "d-m-Y H:i:s";
    protected $table = "bs_examenes_pre_donacion";

    protected $fillable = [
        "solicitud_id",
        "tomo_prueba_id",
        "valido_prueba_id",
        "gruposanguineo_id",
        "titulacion",
        "score",
        "hemoglobina",
        "hematocrito",
        "fenotipo_id",
    ];

    protected $casts = [
        'tomo_prueba_id' => 'integer',
        'valido_prueba_id' => 'integer',
        'gruposanguineo_id' => 'integer',
        'fenotipo_id' => 'integer',
        'solicitud_id' => 'integer',
    ];

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class);
    }
}
