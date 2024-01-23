<?php

namespace Modules\BancoSangre\Models;

use App\Models\ModelBase;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Respuestaencvf extends ModelBase
{

    protected $table = "bs_respuestas_enc_vf";
    protected $appends = ['updated'];

    protected $fillable = [
        "preguntavf_id",
        "solicitud_id",
        "respuestavf_id",
        "respuesta"
    ];

    protected $casts = [
        'preguntavf_id' => 'integer',
        'solicitud_id' => 'integer',
        'respuestavf_id' => 'integer',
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

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class, 'solicitud_id', 'id');
    }

    public function especialistaValidador()
    {
        return $this->belongsTo(especialista::class, 'id_especialista_validador', 'id');
    }

    public function respuestasRePregunta()
    {
        return $this->hasMany(RespuestaRePregunta::class, 'respuesta_enc_vf_id');
    }
}
