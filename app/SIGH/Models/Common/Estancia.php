<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use Carbon\Carbon;

class Estancia extends ModelSIGH {

    protected $table = 'AtencionesEstanciaHospitalaria';

    protected $primaryKey = 'IdEstanciaHospitalaria';

    protected $fillable = [
        'Secuencia',
        'FechaOcupacion',
        'HoraOcupacion',
        'FechaDesocupacion',
        'HoraDesocupacion',
        'IdServicio',
        'IdCama',
        'DiasEstancia',
        'IdMedicoOrdena',
        'IdFacturacionServicio',
        'IdAtencion',
        'LlegoAlServicio',
        'idProducto',
        'IdMedicoOrdenaOrigen',
        'IdDiagnostico',
        'IdUsuarioAuditoria',
    ];

    protected $casts = [
        'Secuencia' => 'integer',
        'FechaOcupacion' => 'date',
        'FechaDesocupacion' => 'date',
        'LlegoAlServicio' => 'boolean',

        'IdServicio' => 'integer',
        'IdCama' => 'integer',
        'IdMedicoOrdena' => 'integer',
        'IdFacturacionServicio' => 'integer',
        'IdAtencion' => 'integer',
        'idProducto' => 'integer',
        'IdMedicoOrdenaOrigen' => 'integer',
        'IdDiagnostico' => 'integer',
        'IdUsuarioAuditoria' => 'integer',
    ];

    protected $appends = [
        'IdMedicoOrdena',
        'IdMedicoRecibe',
    ];

    public function getFechaHoraOcupacionAttribute()
    {
        $fechaHora = $this->FechaOcupacion->format('d-m-Y').' '.$this->HoraOcupacion;
        return Carbon::parse($fechaHora);
    }

    public function getIdMedicoOrdenaAttribute()
    {
        return $this->IdMedicoOrdenaOrigen;
    }

    public function getIdMedicoRecibeAttribute()
    {
        return $this->IdMedicoOrdena;
    }

    public function setIdMedicoOrdenaAttribute($value)
    {
        return $this->attributes['IdMedicoOrdenaOrigen'] = $value;
    }

    public function setIdMedicoRecibeAttribute($value)
    {
        return $this->attributes['IdMedicoOrdena'] = $value;
    }

    public function calDiasEstancia()
    {
        try {
            if($this->FechaOcupacion && $this->HoraOcupacion && $this->FechaDesocupacion && $this->HoraDesocupacion) {
                $horaFechaOcupacion = Carbon::parse($this->FechaOcupacion->format('d-m-Y').' '.$this->HoraOcupacion);
                $horaFechaDesocupacion = Carbon::parse($this->FechaDesocupacion->format('d-m-Y').' '.$this->HoraDesocupacion);
                $horas = $horaFechaDesocupacion->diffInHours($horaFechaOcupacion);
                $dias = number_format($horas/24, 3);
                return $dias;
            }
            return 0;
        } catch (\Exception $e) {
            return 0;
        }

    }

    public function servicio()
    {
        return $this->belongsTo(servicio::class, 'IdServicio', 'IdServicio');
    }

    public function medicoOrdena()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoOrdena', 'IdMedico');
    }

    public function medicoOrdenaOrigen()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoOrdenaOrigen', 'IdMedico');
    }

    public function cama()
    {
        return $this->belongsTo(Cama::class, 'IdCama', 'IdCama')->withDefault();
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function ocuparCama2()
    {
        if($this->IdCama) {
            $this->cama()->update([
                'IdPaciente' => $this->atencion->IdPaciente,
                'IdEstadoCama' => 3,
            ]);
        }
    }

    public function desocuparCama2()
    {
        if($this->IdCama) {
            $this->cama()->update([
                'IdPaciente' => null,
                'IdEstadoCama' => 1,
            ]);
        }
    }

}
