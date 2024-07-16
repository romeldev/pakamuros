<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use Carbon\Carbon;

class EstanciaActual extends ModelSIGH {

    protected $table = 'EstanciaActual';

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

        // (new)
        'FechaRegistro',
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
        'FechaRegistro' => 'datetime',
    ];

    public function getFechaHoraOcupacionAttribute()
    {
        if($this->FechaOcupacion) {
            if($this->HoraOcupacion) {
                return Carbon::parse($this->FechaOcupacion->format('d-m-Y') . ' ' . $this->HoraOcupacion);
            }else {
                return $this->FechaOcupacion;
            }
        }else {
            return null;
        }
    }

    public function getFechaHoraDesocupacionAttribute()
    {
        if($this->FechaDesocupacion) {
            if($this->HoraOcupacion) {
                return Carbon::parse($this->FechaDesocupacion->format('d-m-Y') . ' ' . $this->HoraDesocupacion);
            }else {
                return $this->FechaDesocupacion;
            }
        }else {
            return null;
        }
    }

    public function getIdEstanciaAttribute()
    {
        return $this->IdEstanciaHospitalaria;
    }

    public function setIdEstanciaAttribute($value)
    {
        $this->attributes['IdEstanciaHospitalaria'] = $value;
    }

    public function getIdMedicoEnviaAttribute()
    {
        return $this->IdMedicoOrdenaOrigen;
    }

    public function setIdMedicoEnviaAttribute($value)
    {
        $this->attributes['IdMedicoOrdenaOrigen'] = $value;
    }

    public function getIdMedicoRecibeAttribute()
    {
        return $this->IdMedicoOrdena;
    }

    public function setIdMedicoRecibeAttribute($value)
    {
        $this->attributes['IdMedicoOrdena'] = $value;
    }

    public function getRecibidoAttribute()
    {
        return $this->LlegoAlServicio;
    }

    public function setRecibidoAttribute($value)
    {
        $this->attributes['LlegoAlServicio'] = $value;
    }

    public function medicoEnvia()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoEnvia', 'IdMedico')->withDefault();
    }

    public function medicoRecibe()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoRecibe', 'IdMedico')->withDefault();
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio')->withDefault();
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

    public function calDiasEstancia()
    {
        try {
            if($this->FechaOcupacion && $this->HoraOcupacion && $this->FechaDesocupacion && $this->HoraDesocupacion) {
                $horas = $this->FechaHoraDesocupacion->diffInHours($this->FechaHoraOcupacion);
                // $dias = number_format($horas/24, 3);
                $dias = number_format($horas / 24, 2, '.', '');
                return $dias;
            }
            return 0;
        } catch (\Exception $e) {
            return 0;
        }
    }
}
