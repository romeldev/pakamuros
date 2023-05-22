<?php

namespace Modules\BancoSangre\Models;

use App\Models\ModelBase;

class Viaje extends ModelBase
{

    protected $table = "bs_viajes";

    protected $fillable = [
        "lugar",
        "valorPermanencia",
        "permanencia_id",
        "fechaViaje",
        "postulante_id"
    ];

    protected $casts = [
        'valorPermanencia' => 'integer'
    ];

    public function permanencia()
    {
        return $this->belongsTo(Permanencia::class);
    }

    public function postulante()
    {
        return $this->belongsTo(Postulante::class);
    }
}
