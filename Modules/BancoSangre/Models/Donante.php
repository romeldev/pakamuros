<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Donante extends Model
{
    protected $table = "bs_donantes";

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
        return $this->belongsTo(Consentimiento::class, 'id_consentimiento', 'id');
    }

    public function postulante()
    {
        return $this->belongsTo(Postulante::class, 'id_postulante', 'id');
    }

    public function especialista()
    {
        return $this->belongsTo(Especialista::class, 'id_especialista', 'id');
    }

    public function solicitud()
    {
        return $this->belongsTo(Solicitudes::class, 'id_solicitudes', 'id');
    }
}
