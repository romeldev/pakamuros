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

    public $timestamps = true;
    const CREATED_AT = 'CreatedAt';
    const UPDATED_AT = 'UpdatedAt';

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


    public function saveData($request)
    {
        $isNew = !$this->IdEstancia;

        if($isNew) {
            $this->IdAtencion = $request->IdAtencion;
            $this->Secuencia = $this->Atencion->estancias()->max('Secuencia') + 1;
        }

        $this->IdServicio = $request->IdServicio;
        $this->IdMedicoEnvia = $request->IdMedicoEnvia;
        $this->Recibido = false;
        $this->IdProducto = $this->Servicio->IdProducto;
        $this->IdDiagnostico = $request->IdDiagnostico;
        $this->IdUsuarioAuditoria = auth()->id();
        $this->save();

        // Actualizar servicioEgreso en la atencion

        // Liberar cama en la estancia anterior

        dd('estancia', $this->only([
            'IdServicio',
            'IdMedicoEnvia',
            'Recibido',
            'IdProducto',
            'IdDiagnostico',
            'IdUsuarioAuditoria',
        ]));

        // $this->Secuencia = null;
        // $this->FechaOcupacion = null;
        // $this->HoraOcupacion = null;
        // $this->FechaDesocupacion = null;
        // $this->HoraDesocupacion = null;
        // $this->IdServicio = null;
        // $this->IdCama = null;
        // $this->DiasEstancia = null;
        // $this->IdMedicoOrdena = null;
        // $this->IdFacturacionServicio = null;
        // $this->IdAtencion = null;
        // $this->LlegoAlServicio = null;
        // $this->idProducto = null;
        // $this->IdMedicoOrdenaOrigen = null;
        // $this->IdDiagnostico = null;
        // $this->IdUsuarioAuditoria = null;

        return $this;
    }


    public function ocupar($IdMedico)
    {
        $this->IdMedicoRecibe = $IdMedico;
        $this->Recibido = true;
        $this->FechaOcupacion = now()->format('d-m-Y');
        $this->HoraOcupacion = now()->format('H:i');
        $this->save();

        $estanciaPrevia = $this->Atencion->Estancias()->where('Secuencia', $this->Secuencia-1)->first();
        if($estanciaPrevia) {
            $estanciaPrevia->desocupar();
        }
    }

    public function desocupar()
    {
        $this->FechaDesocupacion = now()->format('Y-m-d');
        $this->HoraDesocupacion = now()->format('H:i:s');
        $this->save();
    }
}
