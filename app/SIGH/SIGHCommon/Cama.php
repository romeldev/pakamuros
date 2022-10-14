<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;
use App\SIGH\SIGHMaster\EstadoCama;
use App\SIGH\SIGHMaster\TipoCama;

class Cama extends ModelSIGH {

    protected $table = 'camas';
    
    protected $primaryKey = 'IdCama';

    protected $fillable = [
        'Codigo',
        'IdServicioPropietario',
        'IdServicioUbicacionActual',
        'IdTiposCama',
        'IdCondicionOcupacion',
        'IdEstadoCama',
        'IdPaciente',
        'X',
        'Y',
    ];

    protected $casts = [
        'IdServicioPropietario' => 'integer',
        'IdServicioUbicacionActual' => 'integer',
        'IdTiposCama' => 'integer',
        'IdCondicionOcupacion' => 'integer',
        'IdEstadoCama' => 'integer',
        'IdPaciente' => 'integer',
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }

    public function movimientos()
    {
        return $this->hasMany(CamaMovimiento::class, 'idCama', 'IdCama');
    }

    public function estadoCama()
    {
        return $this->belongsTo(EstadoCama::class, 'IdEstadoCama', 'IdEstadoCama');
    }

    public function tipoCama()
    {
        return $this->belongsTo(TipoCama::class, 'IdTiposCama', 'IdTipoCama');
    }

    public static function ActualizarIdPaciente($IdPaciente, $IdCama=null) {
        Cama::where('IdPaciente', $IdPaciente)->update('IdPaciente', null);
        if($IdCama) {
            Cama::find('IdCama', $IdCama)->update('IdPaciente', $IdPaciente);
        }
    }
}