<?php

namespace Modules\BancoSangre\Models;

use App\Models\ModelBase;
use App\Models\Paciente;
use App\User;

class Solicitud extends ModelBase
{

    protected $table = "bs_solicitudes";

    protected $fillable = [
        "edad_postulante_anos",
        "postulante_id",
        "fechaSolicitud",
        "horaSolicitud",
        "codigoPostulante",
        "codigoDonante",
        "estadoexamenfisico_id",
        "obser_examenFisico",
        "precalificacion_id",
        "tipodonante_id",
        "calificadonante_id",
        "id_pacienteGalenhos",
        "diferido",
        "motivo_diferido",
    ];

    protected $casts = [
        'tipodonante_id' => 'integer',
        'id_pacienteGalenhos' => 'integer',
        'calificadonante_id' => 'integer',
        'precalificacion_id' => 'integer',
        'estadoexamenfisico_id' => 'integer',
        'postulante_id' => 'integer',
        'diferido' => 'boolean',
    ];

    public function getShowBtnsAttribute()
    {
        $btns = (object)['edit' => true, 'delete' => true];
        return $btns;
        if ($this->id == 1) return $btns;
        if (auth()->check()) {
            $usr = auth()->user();
            $is_admin = $usr->is_admin;
            $btns->edit = $is_admin;
            $btns->delete = $is_admin;
        }
        return $btns;
    }

    public function setCodigoPostulanteAttribute($value)
    {
        if ($value !== null) {
            $value = str_pad($value, 7, '0', STR_PAD_LEFT);
            $this->attributes['codigoPostulante'] = $value;
        }
    }

    public function setCodigoDonanteAttribute($value)
    {
        if ($value !== null) {
            $value = str_pad($value, 7, '0', STR_PAD_LEFT);
            $this->attributes['codigoDonante'] = $value;
        }
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_pacienteGalenhos', 'IdPaciente');
    }

    public function postulante()
    {
        return $this->belongsTo(Postulante::class, 'postulante_id');
    }

    public function estadoExamenFisico()
    {
        return $this->belongsTo(EstadoExamenFisico::class, 'estadoexamenfisico_id');
    }

    public function preCalificacion()
    {
        return $this->belongsTo(Calificacion::class, 'precalificacion_id');
    }

    public function precalificacionDetalle()
    {
        return $this->hasOne(PrecalificacionDetalle::class);
    }

    public function tipoDonante()
    {
        return $this->belongsTo(TiposDonante::class, 'tipodonante_id');
    }

    public function calificaDonante()
    {
        return $this->belongsTo(CalificaDonante::class, 'calificadonante_id');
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
        return $this->hasOne(ExamenFisico::class,  'solicitud_id');
    }

    public function examenPreDonacion()
    {
        return $this->hasOne(ExamenPreDonacion::class,  'solicitud_id');
    }

    public function donantes()
    {
        return $this->hasMany(Donante::class,  'solicitud_id');
    }

    public function especialistaEntrevista()
    {
        return $this->belongsTo(User::class,  'especialista_entrev_id');
    }

    public function especialistaValida()
    {
        return $this->belongsTo(User::class,  'especialista_validador_id');
    }

    public static function generateCodigoPost(): int
    {
        return ((int) parent::max('codigoPostulante')) + 1;
    }

    public static function generateCodigoDon(): int
    {
        return ((int) parent::max('codigoDonante')) + 1;
    }
}
