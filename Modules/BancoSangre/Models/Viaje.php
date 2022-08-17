<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Viaje extends Model
{

    protected $table = "bs_viajes";
    protected $dateFormat = "d-m-Y H:i:s";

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
