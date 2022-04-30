<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Viaje extends Model
{

    protected $connection = 'sqlsrv';
    protected $table = "bs_viaje";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "lugar",
        "valorPermanencia",
        "permanencia_id",
        "fechaViaje",
        "id_postulante"
    ];

    public function permanencia()
    {
        return $this->belongsTo(Permanencia::class);
    }

    public function postulante()
    {
        return $this->belongsTo(postulante::class, 'id_postulante', 'id');
    }
}
