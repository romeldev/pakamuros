<?php

namespace Modules\ConsultaExterna\Models;

use Carbon\Carbon;
use App\Models\Atencion;
use App\Models\Paciente;
use App\Models\Servicio;
use App\Models\ModelSIGH;
use Modules\Programacion\Models\Medico;
use Modules\Programacion\Models\Consultorio;
use App\Models\Admision\FacturacionCuentaAtencion;
use Modules\ArchivoClinico\Models\MovimientoHistoria;

class Cita extends ModelSIGH
{
    protected $table = 'Citas';

    protected $primaryKey = 'IdCita';

    protected $fillable = [
        'Fecha',
        'HoraInicio',
        'HoraFin',
        'IdPaciente',
        'IdEstadoCita',
        'IdAtencion',
        'IdMedico',
        'IdEspecialidad',
        'IdServicio',
        'IdProgramacion',
        'IdProducto',
        'FechaSolicitud',
        'HoraSolicitud',
        'EsCitaAdicional',
        'FechaReferencia',
    ];

    protected $casts = [
        'Fecha' => 'date',
        'IdPaciente' => 'integer',
        'IdEstadoCita' => 'integer',
        'IdAtencion' => 'integer',
        'IdMedico' => 'integer',
        'IdEspecialidad' => 'integer',
        'IdServicio' => 'integer',
        'IdProgramacion' => 'integer',
        'IdProducto' => 'integer',
        'FechaSolicitud' => 'date',
        'EsCitaAdicional' => 'boolean',
        'FechaReferencia' => 'string',
    ];

    public function getFechaReferenciaAttribute()
    {
        $fecha = $this->attributes['FechaReferencia'];

        if(trim($fecha)!==''){
            return Carbon::createFromFormat('d/m/Y', $fecha);
        }else {
            return null;
        }
    }

    public function getFechaInicioAttribute()
    {
        return Carbon::parse($this->Fecha->format('Y-m-d').' '.$this->HoraInicio);
    }

    public function getFechaFinAttribute()
    {
        if($this->HoraInicio > $this->HoraFin) {
            return Carbon::parse($this->Fecha->format('d-m-Y').' '.$this->HoraFin)->addDay();
        }else {
            return Carbon::parse($this->Fecha->format('Y-m-d').' '.$this->HoraFin);
        }
    }

    public function atencion(){ //all
        return $this->belongsTo(Atencion::class, 'IdAtencion');
    }

    public function servicio(){ //all
        return $this->belongsTo(Servicio::class, 'IdServicio','IdServicio');
    }

    public function paciente(){ //all
        return $this->belongsTo(Paciente::class, 'IdPaciente','IdPaciente');
    }

    public function ultimoMovimiento(){ //all
        return $this->hasOne(MovimientoHistoria::class, 'IdPaciente', 'IdPaciente')->latest('IdMovimiento');
    }

    public function Medico(){
        return $this->belongsTo(Medico::class,'IdMedico')->withDefault();
    }
    public function Especialidades(){
        return $this->belongsTo(Servicio::class,'IdEspecialidad')->withDefault();
    }
    public function Servicios(){
        //return $this->belongsTo(Consultorio::class,'IdConsultorio')->withDefault();
        return $this->belongsTo(Consultorio::class,'IdServicio')->withDefault();
    }
}
