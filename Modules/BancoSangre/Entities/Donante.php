<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Donante extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = "bs_donante";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "codigo",
        "fechaConsentimiento",
        "id_consentimiento",
        "id_postulante",
        "id_especialista",
        "id_solicitudes"
    ];

    public function consentimiento()
    {
        return $this->belongsTo(consentimiento::class, 'id_consentimiento', 'id');
    }

    public function postulante()
    {
        return $this->belongsTo(postulante::class, 'id_postulante', 'id');
    }

    public function especialista()
    {
        return $this->belongsTo(especialista::class, 'id_especialista', 'id');
    }

    public function solicitud()
    {
        return $this->belongsTo(solicitudes::class, 'id_solicitudes', 'id');
    }
}
