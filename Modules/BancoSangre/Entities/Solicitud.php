<?php

namespace Modules\BancoSangre\Entities;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Solicitud extends Model
{

    protected $connection = 'sqlsrv';
    protected $table = "bs_solicitudes";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "id_postulante",
        "fechaSolicitud",
        "codigoPostulante",
        "id_estadoExamenFisico",
        "obser_examenFisico",
        "id_precalifica",
        "motivoRetorno",
        "tiempoRetorno",
        "fechaRetorno",
        "motivoDefinitivo",
        "fechaPrecalifica",
        "fechaUltimaMenstruación",
        "fechaUltimoParto",
        "numGestaciones",
        "id_tipoDonante",
        "id_calificaDonante",
        "id_pacienteGalenhos"
    ];

    public function postulante()
    {
        return $this->belongsTo(postulante::class, 'id_postulante', 'id');
    }

    public function estadoExamenFisico()
    {
        return $this->belongsTo(estadoExamenFisico::class, 'id_estadoExamenFisico', 'id');
    }

    public function preCalifica()
    {
        return $this->belongsTo(preCalifica::class, 'id_precalifica', 'id');
    }

    public function tipoDonante()
    {
        return $this->belongsTo(tiposDonante::class, 'id_tipoDonante', 'id');
    }

    public function calificaDonante()
    {
        return $this->belongsTo(calificaDonante::class, 'id_calificaDonante', 'id');
    }

    public function respuestasEncVF()
    {
        return $this->hasMany(respuestaEncVF::class, 'id', 'id_solicitudes');
    }

    public function examenesFisicos()
    {
        return $this->hasMany(examenFisico::class, 'id', 'id_solicitudes');
    }

    public function donantes()
    {
        return $this->hasMany(donante::class, 'id', 'id_solicitudes');
    }
    public function setFechaSolicitudAttribute($value)
    {
        $this->attributes['fechaSolicitud'] = Carbon::parse($value)->format('d-m-Y H:i');
    }
}
