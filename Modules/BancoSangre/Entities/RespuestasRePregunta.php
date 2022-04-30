<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RespuestasRePregunta extends Model
{

    protected $connection = 'sqlsrv';
    protected $table = "bs_respuestasRePregunta";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "respuesta",
        "codigo",
        "id_preguntasVF",
        "id_respuestaEncVF"
    ];

    public function preguntasVF()
    {
        return $this->belongsTo(preguntasVF::class, 'id_preguntasVF', 'id');

    }

    public function respuestaEncVF()
    {
        return $this->belongsTo(respuestaEncVF::class, 'id_respuestaEncVF', 'id');

    }
}
