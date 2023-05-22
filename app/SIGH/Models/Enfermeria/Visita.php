<?php

namespace App\SIGH\Models\Enfermeria;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Servicio;
use Awobaz\Compoships\Database\Eloquent\Relations\HasMany;

class Visita extends ModelSIGH {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'Enfermeria_Visitas';

    // protected $primaryKey = 'IdVisita';
    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'IdVisita',         //PK
        'IdCuentaAtencion', //PK
        'FechaHoraVisita',
        'IdServicio',
        'Observaciones',
        'IdCama',
        'IdEmpleadoEnfermera',
        'IngresoValorizacion',
    ];

    protected $casts = [
        'IdVisita' => 'integer',
        'IdCuentaAtencion' => 'integer',
        'FechaHoraVisita' => 'datetime',
        'IdServicio' => 'integer',
        'IdCama' => 'integer',
        'IdEmpleadoEnfermera' => 'integer',
        'IngresoValorizacion' => 'boolean',
    ];

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio')->withDefault();
    }

    public function cama()
    {
        return $this->belongsTo(Cama::class, 'IdCama', 'IdCama')->withDefault();
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleadoEnfermera', 'IdEmpleado')->withDefault();
    }

    // public function variables()
    // {
    //     return $this->hasMany(Variable::class, 'IdVisita', 'IdVisita');
    // }

    // public function valoresCombo()
    // {
    //     return $this->hasMany(ValorCombo::class, 'IdVisita', 'IdVisita');
    // }

    public function variables(): HasMany
    {
        return $this->hasMany(Variable::class,
            [ 'IdCuentaAtencion', 'IdVisita' ],
            [ 'IdCuentaAtencion', 'IdVisita' ],
        );
    }

    public function valoresCombo(): HasMany
    {
        return $this->hasMany(ValorCombo::class,
            [ 'IdCuentaAtencion', 'IdVisita' ],
            [ 'IdCuentaAtencion', 'IdVisita' ],
        );
    }

    public function tratamientosDosis(): HasMany
    {
        return $this->hasMany(TratramientoDosis::class,
            [ 'IdCuentaAtencion', 'IdVisita' ],
            [ 'IdCuentaAtencion', 'IdVisita' ],
        );
    }
}
