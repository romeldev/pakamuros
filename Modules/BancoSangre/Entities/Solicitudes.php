<?php

namespace Modules\BancoSangre\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class solicitudes extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv';
    protected $table = "bs_solicitudes";
    protected $primaryKey = "id";
    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = [
        "idbs_postulante",
        "fechaSolicitud",
        "codigoPostulante",
        "idbs_estadoExamenFisico",
        "obser_examenFisico",
        "idbs_precalifica",
        "motivoRetorno",
        "tiempoRetorno",
        "fechaRetorno",
        "motivoDefinitivo",
        "fechaPrecalifica",
        "fechaUltimaMenstruación",
        "fechaUltimoParto",
        "numGestaciones",
        "idbs_tiposDonante",
        "idbs_calificaDonante",
        "id_pacienteGalenhos"
    ];

    public function postulante()
    {
        return $this->belongsTo(postulante::class, 'idbs_postulante', 'id');
    }

    public function estadoExamenFisico()
    {
        return $this->belongsTo(estadoExamenFisico::class, 'idbs_estadoExamenFisico', 'id');
    }

    public function preCalifica()
    {
        return $this->belongsTo(preCalifica::class, 'idbs_precalifica', 'id');
    }

    public function tipoDonante()
    {
        return $this->belongsTo(tiposDonante::class, 'idbs_tiposDonante', 'id');
    }

    public function calificaDonante()
    {
        return $this->belongsTo(calificaDonante::class, 'idbs_calificaDonante', 'id');
    }

    public function respuestasEncVF()
    {
        return $this->hasMany(respuestaEncVF::class, 'id', 'idbs_solicitudes');
    }

    public function examenesFisicos()
    {
        return $this->hasMany(examenFisico::class, 'id', 'idbs_solicitudes');
    }

    public function donantes()
    {
        return $this->hasMany(donante::class, 'id', 'idbs_solicitudes');
    }



    protected static function newFactory()
    {
        return \Modules\BancoSangre\Database\factories\SolicitudesFactory::new();
    }
}
