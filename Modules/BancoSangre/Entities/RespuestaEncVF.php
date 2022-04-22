<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class respuestaEncVF extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = "bs_respuestaEncVF";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "idbs_respuestaVF",
        "idbs_preguntasVF",
        "idbs_especialista_entrev",
        "idbs_solicitudes",
        "idbs_especialista_validador"
    ];

    public function respuestaVF()
    {
        return $this->belongsTo(respuestaVF::class, 'idbs_respuestaVF', 'id');
    }

    public function preguntasVF()
    {
        return $this->belongsTo(preguntasVF::class, 'idbs_preguntasVF', 'id');
    }

    public function especialistaEntrevista()
    {
        return $this->belongsTo(especialista::class, 'idbs_especialista_entrev', 'id');
    }

    public function solicitudes()
    {
        return $this->belongsTo(solicitudes::class, 'idbs_solicitudes', 'id');
    }

    public function especialistaValidador()
    {
        return $this->belongsTo(especialista::class, 'idbs_especialista_validador', 'id');
    }

    public function respuestasRePregunta()
    {
        return $this->hasMany(respuestasRePregunta::class, 'id', 'idbs_respuestaEncVF');
    }

    
    protected static function newFactory()
    {
        return \Modules\BancoSangre\Database\factories\RespuestaEncVFFactory::new();
    }
}
