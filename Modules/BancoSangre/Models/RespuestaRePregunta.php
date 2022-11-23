<?php

namespace Modules\BancoSangre\Models;

use App\Models\ModelBase;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RespuestaRePregunta extends ModelBase
{

    protected $table = "respuesta_re_preguntas";

    protected $fillable = [
        "respuesta",
        "codigo",
        "pregunta_vf_id",
        "respuesta_enc_vf_id"
    ];

    public function preguntasVF()
    {
        return $this->belongsTo(preguntasVF::class, 'pregunta_vf_id');

    }

    public function respuestaEncVF()
    {
        return $this->belongsTo(respuestaEncVF::class, 'respuesta_enc_vf_id');

    }
}
