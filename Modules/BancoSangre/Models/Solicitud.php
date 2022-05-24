<?php

namespace Modules\BancoSangre\Models;

use App\Models\Paciente;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Solicitud extends Model
{

    protected $table = "bs_solicitudes";
    protected $dateFormat = "d-m-Y H:i:s";

    protected $fillable = [
        "postulante_id",
        "fechaSolicitud",
        "horaSolicitud",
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

    protected $casts = [
        'tipodonante_id' => 'integer',
        'id_pacienteGalenhos' => 'integer',
        'calificadonante_id' => 'integer',
        'precalificacion_id' => 'integer',
        'estadoexamenfisico_id' => 'integer',
        'postulante_id' => 'integer',
    ];

    public function getShowBtnsAttribute()
    {
        $btns = (object)['edit' => true, 'delete' => true];
        if ($this->id == 1) return $btns;
        if (auth()->check()) {
            $usr = auth()->user();
            $btns->edit = $this->estadoexamenfisico_id != 3 || $usr->is_admin;
            $btns->delete = $usr->is_admin;
        }
        return $btns;
    }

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

    public function respuestasExaminador()
    {
        return $this->hasMany(Respuestaencvf::class)->whereHas('preguntavf', function ($q) {
            $q->where('catalogo_id', '=', 1);
        });
    }
    public function respuestasEntrevistador()
    {
        return $this->hasMany(Respuestaencvf::class)->whereHas('preguntavf', function ($q) {
            $q->where('catalogo_id', '=', 2);
        });
    }

    public function examenFisico()
    {
        return $this->hasOne(examenFisico::class,  'solicitud_id');
    }

    public function donantes()
    {
        return $this->hasMany(donante::class,  'solicitud_id');
    }

    public static function generateCodigoPost(): int
    {
        return ((int) parent::max('codigoPostulante')) + 1;
    }
}
