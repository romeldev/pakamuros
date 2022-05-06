<?php

namespace Modules\BancoSangre\Models;

use App\Models\Paciente;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Solicitud extends Model
{

    protected $table = "bs_solicitudes";

    protected $fillable = [
        "postulante_id",
        "fechaSolicitud",
        "codigoPostulante",
        "estadoexamenfisico_id",
        "obser_examenFisico",
        "precalificacion_id",
        "motivoRetorno",
        "tiempoRetorno",
        "fechaRetorno",
        "motivoDefinitivo",
        "fechaPrecalifica",
        "fechaUltimaMenstruación",
        "fechaUltimoParto",
        "numGestaciones",
        "tipodonante_id",
        "calificadonante_id",
        "id_pacienteGalenhos"
    ];

    public function postulante()
    {
        return $this->belongsTo(postulante::class, 'postulante_id');
    }

    public function estadoExamenFisico()
    {
        return $this->belongsTo(estadoExamenFisico::class, 'estadoexamenfisico_id');
    }

    public function preCalificacion()
    {
        return $this->belongsTo(preCalificacion::class, 'precalificacion_id');
    }

    public function tipoDonante()
    {
        return $this->belongsTo(tiposDonante::class, 'tipodonante_id');
    }

    public function calificaDonante()
    {
        return $this->belongsTo(calificaDonante::class, 'calificadonante_id');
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
