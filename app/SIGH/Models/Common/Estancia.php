<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use Awobaz\Compoships\Compoships;
use Carbon\Carbon;

class Estancia extends ModelSIGH {

    use Compoships;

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
        'IdMedicoEnvia',
        'IdMedicoRecibe',
        'FechaHoraOcupacion',
        'FechaHoraDesocupacion',
    ];

    public function factProducto()
    {
        return $this->hasOne(EstanciaFactProducto::class, 'IdEstanciaHospitalaria', 'IdEstancia')->withDefault();
    }

    public function evoluciones()
    {
        return $this->hasMany(Evolucion::class, ['IdAtencion', 'SecuenciaEstancia'], ['IdAtencion', 'Secuencia']);
    }

    public function getIdEstanciaAttribute()
    {
        return $this->IdEstanciaHospitalaria;
    }
    public function setIdEstanciaAttribute($value)
    {
        return $this->attributes['IdEstanciaHospitalaria'] = $value;
    }

    public function getFechaHoraOcupacionAttribute()
    {
        if($this->FechaOcupacion) {
            $fechaHora = $this->FechaOcupacion->format('d-m-Y').' '.$this->HoraOcupacion;
            return Carbon::parse($fechaHora);
        }
        return null;
    }

    public function getFechaHoraDesocupacionAttribute()
    {
        if($this->FechaDesocupacion){
            $fechaHora = $this->FechaDesocupacion->format('d-m-Y').' '.$this->HoraDesocupacion;
            return Carbon::parse($fechaHora);
        }
        return null;
    }

    public function getIdMedicoEnviaAttribute()
    {
        return $this->IdMedicoOrdenaOrigen;
    }
    public function setIdMedicoEnviaAttribute($value)
    {
        return $this->attributes['IdMedicoOrdenaOrigen'] = $value;
    }

    public function getIdMedicoRecibeAttribute()
    {
        return $this->IdMedicoOrdena;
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
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio')->withDefault();
    }

    public function medicoEnvia()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoEnvia', 'IdMedico')->withDefault();
    }

    public function medicoRecibe()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoRecibe', 'IdMedico')->withDefault();
    }

    // public function medicoOrdena()
    // {
    //     return $this->belongsTo(Medico::class, 'IdMedicoOrdena', 'IdMedico')->withDefault();
    // }

    // public function medicoOrdenaOrigen()
    // {
    //     return $this->belongsTo(Medico::class, 'IdMedicoOrdenaOrigen', 'IdMedico')->withDefault();
    // }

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

    public function producto()
    {
        return $this->belongsTo(CatalogoServicio::class, 'idProducto', 'IdProducto');
    }

    public static function anterior($IdEstancia): ?Estancia
    {
        $estancia = Estancia::find($IdEstancia);
        $estanciaAnterior = Estancia::where('IdAtencion', $estancia->IdAtencion)
            ->where('Secuencia', $estancia->Secuencia-1)
            ->latest('Secuencia')
            ->first();

        return $estanciaAnterior;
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
