<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class respuestasRePregunta extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = "bs_respuestasRePregunta";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "respuesta",
        "codigo",
        "idbs_preguntasVF",
        "idbs_respuestaEncVF"
    ];

    public function preguntasVF()
    {
        return $this->belongsTo(preguntasVF::class, 'idbs_preguntasVF', 'id');
   
    }

    public function respuestaEncVF()
    {
        return $this->belongsTo(respuestaEncVF::class, 'idbs_respuestaEncVF', 'id');
   
    }
    

    protected static function newFactory()
    {
        return \Modules\BancoSangre\Database\factories\RespuestasRePreguntaFactory::new();
    }
}
