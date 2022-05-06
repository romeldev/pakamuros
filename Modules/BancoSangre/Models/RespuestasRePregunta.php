<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RespuestasRePregunta extends Model
{

    protected $table = "respuesta_re_preguntas";

    protected $fillable = [
        "respuesta",
        "codigo",
        "pregunta_vf_id",
        "respuestas_enc_vf_id"
    ];

    public function preguntasVF()
    {
        return $this->belongsTo(preguntasVF::class, 'pregunta_vf_id');

    }

    public function respuestaEncVF()
    {
        return $this->belongsTo(respuestaEncVF::class, 'respuestas_enc_vf_id');

    }
}
