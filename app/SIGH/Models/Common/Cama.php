<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\CondicionOcupacion;
use App\SIGH\Models\Maestra\EstadoCama;
use App\SIGH\Models\Maestra\TipoCama;

class Cama extends ModelSIGH {

    protected $table = 'camas';

    protected $primaryKey = 'IdCama';

    CONST ESTADO_DISPONIBLE = 1;

    CONST ESTADO_OCUPADA = 3;

    protected $fillable = [
        'Codigo',
        'IdServicioPropietario',
        'IdServicioUbicacionActual',
        'IdTiposCama',
        'IdCondicionOcupacion',
        'IdEstadoCama',
        'IdPaciente',
        
        // (new)
        'IdEstancia',
        'IdAtencion',
        'ConOxigeno',
        'ConVentilador'
    ];

    protected $casts = [
        'IdServicioPropietario' => 'integer',
        'IdServicioUbicacionActual' => 'integer',
        'IdTiposCama' => 'integer',
        'IdCondicionOcupacion' => 'integer',
        'IdEstadoCama' => 'integer',
        'IdPaciente' => 'integer',

        'IdEstancia' => 'integer',
        'IdAtencion' => 'integer',
        'ConOxigeno' => 'boolean',
        'ConVentilador' => 'boolean',
    ];
    

    public function getIdServicioActualAttribute()
    {
        return $this->IdServicioUbicacionActual;
    }

    public function setIdServicioActualAttribute($value)
    {
        $this->attributes['IdServicioUbicacionActual'] = $value;
    }

    public function getIdEstadoAttribute()
    {
        return $this->IdEstadoCama;
    }

    public function setIdEstadoAttribute($value)
    {
        $this->attributes['IdEstadoCama'] = $value;
    }

    public function getIdTipoAttribute()
    {
        return $this->IdTiposCama;
    }

    public function setIdTipoAttribute($value)
    {
        $this->attributes['IdTiposCama'] = $value;
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function estancia()
    {
        return $this->belongsTo(Estancia::class, 'IdEstancia', 'IdEstancia')->withDefault();
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente')->withDefault();
    }

    public function estancias()
    {
        return $this->hasMany(Estancia::class, 'IdCama', 'IdCama');
    }

    public function movimientos()
    {
        return $this->hasMany(CamaMovimiento::class, 'idCama', 'IdCama');
    }

    public function estadoCama()
    {
        return $this->belongsTo(EstadoCama::class, 'IdEstadoCama', 'IdEstadoCama')->withDefault();
    }

    public function estado()
    {
        return $this->belongsTo(EstadoCama::class, 'IdEstadoCama', 'IdEstadoCama')->withDefault();
    }

    public function servicioPropietario()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioPropietario', 'IdServicio')->withDefault();
    }

    public function servicioActual()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioPropietario', 'IdServicio')->withDefault();
    }

    public function servicioUbicacionActual()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioUbicacionActual', 'IdServicio')->withDefault();
    }

    public function tipoCama()
    {
        return $this->belongsTo(TipoCama::class, 'IdTiposCama', 'IdTipoCama')->withDefault();
    }

    public function condicionOcupacion()
    {
        return $this->belongsTo(CondicionOcupacion::class, 'IdCondicionOcupacion', 'IdCondicionOcupacion')->withDefault();
    }

    public static function desocupar($IdPaciente)
    {
        $camas = Cama::where('IdPaciente', $IdPaciente)->get();

        $camas->each(function($cama) {
            $cama->update([
                'IdEstadoCama' => Cama::ESTADO_DISPONIBLE,
                'IdPaciente' => null,
                'IdEstancia' => null, //add
                'IdAtencion' => null, //add
            ]);
        });

        return $camas;
    }

    public static function ocupar($IdCama, $IdPaciente)
    {
        $camasDesocupadas = Cama::desocupar($IdPaciente);
        $cama = Cama::find($IdCama);
        $cama->update([
            'IdEstadoCama' => Cama::ESTADO_OCUPADA,
            'IdPaciente' => $IdPaciente
        ]);
        return $cama;
    }

    public static function ActualizarIdPaciente($IdPaciente, $IdCama=null) {
        Cama::where('IdPaciente', $IdPaciente)->update('IdPaciente', null);
        if($IdCama) {
            Cama::find('IdCama', $IdCama)->update('IdPaciente', $IdPaciente);
        }
    }


    public static function liberar($IdPaciente=null, $IdCama=null)
    {
        if($IdCama || $IdPaciente) {
            $result = Cama::query()
                ->when($IdPaciente, function($q, $value) {
                    $q->where('IdPaciente', $value);
                })
                ->when($IdCama, function($q, $value) {
                    $q->where('IdCama', $value);
                })
                ->update([
                    'IdEstadoCama' => Cama::ESTADO_DISPONIBLE,
                    'IdPaciente' => null,
                ]);
            return $result;
        }
        return null;
    }

    public static function recibir($IdPaciente, $IdCama, $IdServicio, $autoDesocupar=true)
    {
        if($autoDesocupar) {
            Cama::liberar($IdPaciente, $IdCama);
        }

        $cama = Cama::find($IdCama);
        $cama->IdPaciente = $IdPaciente;
        $cama->IdServicioUbicacionActual = $IdServicio?? $cama->IdServicioPropietario; 
        $cama->IdEstadoCama = Cama::ESTADO_OCUPADA;
        $cama->save();
        return $cama;
    }

    public function ocupar2($IdCama=null, $IdPaciente=null)
    {

    }

    public static function desocupar2($IdCama=null, $IdPaciente=null)
    {
        if($IdCama || $IdPaciente) {
            $result = Cama::query()
                ->when($IdPaciente, function($q, $value) {
                    $q->where('IdPaciente', $value);
                })
                ->when($IdCama, function($q, $value) {
                    $q->where('IdCama', $value);
                })
                ->update([
                    'IdEstadoCama' => Cama::ESTADO_DISPONIBLE,
                    'IdPaciente' => null,
                ]);
            return $result;
        }

        return null;
    }
}
