<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RespuestaEncVF extends Model
{

    protected $connection = 'sqlsrv';
    protected $table = "bs_respuestaEncVF";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "id_respuestaVF",
        "id_preguntasVF",
        "id_especialista_entrev",
        "id_solicitudes",
        "id_especialista_validador"
    ];

    public function respuestaVF()
    {
        return $this->belongsTo(respuestaVF::class, 'id_respuestaVF', 'id');
    }

    public function preguntasVF()
    {
        return $this->belongsTo(preguntasVF::class, 'id_preguntasVF', 'id');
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
        return $this->hasMany(respuestasRePregunta::class, 'id', 'id_respuestaEncVF');
    }
}
