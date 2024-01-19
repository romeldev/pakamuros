<?php

namespace Modules\ArchivoClinico\Models;

use App\Models\Admision\FacturacionCuentaAtencion;
use App\Models\Atencion;
use App\Models\Especialidad;
use App\Models\HistoriaClinica\MovimientoHistoriaClinica;
use App\Models\ModelBase;
use App\Models\Paciente;
use App\Models\Servicio;
use App\SIGH\Models\Common\Cita;
use App\User;

class CitaAsignada extends ModelBase
{
    protected $table = 'arch_citas_asignadas';

    public $casts = [
        'cita_id'                       => 'integer',
        'atencion_id'                   => 'integer',
        'paciente_id'                   => 'integer',
        'medico_id'                     => 'integer',
        'especialidad_id'               => 'integer',
        'servicio_id'                   => 'integer',
        'hc'                            => 'integer',
        'empleado_id'                   => 'integer',
        'estado_busqueda_id'            => 'integer',
        'gestion_id'                    => 'integer',
        'motivo_hc_no_ubicada_id'       => 'integer',
        'digito_hc'                     => 'string',
        'observacion'                   => 'string',
        'fecha_cita'                    => 'date',
        'hora_cita'                     => 'time',
    ];

    public function getUbicacionAttribute()
    {
        if ($this->lastMovimiento){
            return $this->lastMovimiento->destino->Nombre;
        }
        return null;
    }

    public function digito(){
        return $this->belongsTo(Colordigito::class, 'digito_hc','digito');
    }

    public function cita(){
        return $this->belongsTo(Cita::class, 'cita_id');
    }

    public function atencion(){
        return $this->belongsTo(Atencion::class, 'atencion_id');
    }

    public function paciente(){
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public function medico(){
        return $this->belongsTo(User::class, 'medico_id');
    }

    public function especialidad(){
        return $this->belongsTo(Especialidad::class, 'especialidad_id');
    }

    public function servicio(){
        return $this->belongsTo(Servicio::class, 'servicio_id');
    }

    public function empleado(){
        return $this->belongsTo(User::class, 'empleado_id');
    }

    public function estadoBusqueda(){
        return $this->belongsTo(EstadoBusquedaHC::class, 'estado_busqueda_id');
    }

    public function gestion(){
        return $this->belongsTo(Gestion::class, 'gestion_id');
    }

    public function motivoHcNoUbicada(){
        return $this->belongsTo(MotivoHCNoUbicada::class, 'motivo_hc_no_ubicada_id');
    }

    public function lastMovimiento(){
        return $this->hasOne(MovimientoHistoriaClinica::class, 'IdPaciente', 'paciente_id')->latest('FechaMovimiento');
    }
    public function ultimoMovimiento(){
        return $this->hasOne(MovimientoHistoria::class, 'IdPaciente', 'paciente_id')->latest('IdMovimiento');
    }
    public function facturacionCuentaAtencion(){
        return $this->belongsTo(FacturacionCuentaAtencion::class,'atencion_id', 'IdCuentaAtencion');
    }

    //convert cita into citaAsignada
    public static function NewFromCita(Cita $cita): CitaAsignada
    {
        $citaAsignada = CitaAsignada::where('cita_id', $cita->IdCita)->first();
        if ($citaAsignada) {
            return $citaAsignada;
        }
        $citaAsignada = new CitaAsignada();
        $citaAsignada->cita_id              = $cita->IdCita;
        $citaAsignada->atencion_id          = $cita->IdAtencion;
        $citaAsignada->atencion_cuenta_id   = $cita->atencion->IdCuentaAtencion;
        $citaAsignada->paciente_id          = $cita->IdPaciente;
        $citaAsignada->medico_id            = $cita->IdMedico;
        $citaAsignada->especialidad_id      = $cita->IdEspecialidad;
        $citaAsignada->servicio_id          = $cita->IdServicio;
        $citaAsignada->estado_busqueda_id   = 1;
        $citaAsignada->hc                   = $cita->paciente->NroHistoriaClinica;
        $citaAsignada->digito_hc            = substr($citaAsignada->hc, -1);
        $citaAsignada->fecha_cita           = $cita->Fecha;
        $citaAsignada->hora_cita            = $cita->HoraInicio;
        $citaAsignada->save();
        return $citaAsignada;
    }

}
