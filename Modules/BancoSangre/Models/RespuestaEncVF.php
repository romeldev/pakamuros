<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Respuestaencvf extends Model
{

    protected $table = "bs_respuestas_enc_vf";
    protected $dateFormat = "d-m-Y H:i:s";
    protected $appends = ['updated'];

    protected $fillable = [
        "preguntavf_id",
        "solicitud_id",
        "especialista_entrev_id",
        "especialista_validador_id",
        "respuestavf_id",
        "respuesta"
    ];

    public function getUpdatedAttribute()
    {
        return false;
    }

    public function respuestaVF()
    {
        return $this->belongsTo(respuestaVF::class, 'id_respuestaVF', 'id');
    }

    public function preguntavf()
    {
        return $this->belongsTo(Preguntavf::class, 'preguntavf_id');
    }

    public function especialistaEntrevista()
    {
        return $this->belongsTo(especialista::class, 'id_especialista_entrev', 'id');
    }

    public function solicitudes()
    {
        return $this->belongsTo(solicitudes::class, 'id_solicitudes', 'id');
    }

    public function especialistaValidador()
    {
        return $this->belongsTo(especialista::class, 'id_especialista_validador', 'id');
    }

    public function respuestasRePregunta()
    {
        return $this->hasMany(respuestaRePregunta::class, 'pregunta_vf_id');
    }
}
