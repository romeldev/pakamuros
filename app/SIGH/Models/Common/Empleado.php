<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\TipoEmpleado;

class Empleado extends ModelSIGH
{

    protected $table = 'Empleados';

    protected $primaryKey = 'IdEmpleado';

    protected $fillable = [
        'ApellidoPaterno',
        'ApellidoMaterno',
        'Nombres',
        'IdCondicionTrabajo',
        'IdTipoEmpleado',
        'DNI',
        'CodigoPlanilla',
        'FechaIngreso',
        'FechaAlta',
        'Usuario',
        'Clave',
        'loginEstado',
        'loginPC',
        'FechaNacimiento',
        'idTipoDestacado',
        'IdEstablecimientoExterno',
        'HisCodigoDigitador',
        'ReniecAutorizado',
        'idTipoDocumento',
        'idSupervisor',
        'esActivo',
        'AccedeVWeb',
        'ClaveVWeb',
        'session_id',
        'password',
        'key_fact',

        'NroDocumento', // (new)
    ];

    protected $casts = [
        'idTipoDocumento' => 'integer',
        'FechaNacimiento' => 'date',
    ];


    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEmpleado,
                'text'  => $item->ApellidosNombres,
            ];
        });
    }
    public function scopeDisplayObstetras($builder)
    {
        return $builder->where('esActivo', true)->get()->transform(function ($item) {
            return [
                'value' => $item->IdEmpleado,
                'text'  => $item->ApellidosNombres,
            ];
        });
    }


    public function scopeDisplaySelectHc($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEmpleado,
                'text'  => $item->ApellidosNombres,
                'ApellidoPaterno' => $item->ApellidoPaterno,
                'ApellidoMaterno' => $item->ApellidoMaterno,
                'Nombres'         => $item->Nombres
            ];
        });
    }

    public function getApellidosNombresAttribute()
    {

        return trim(implode(" ", [$this->ApellidoPaterno, $this->ApellidoMaterno,  $this->Nombres]));
    }

    public function tipoEmpleado()
    {
        return $this->belongsTo(TipoEmpleado::class, 'IdTipoEmpleado', 'IdTipoEmpleado');
    }

    public function empleadoCargos()
    {
        return $this->hasMany(EmpleadoCargo::class, 'idEmpleado', 'IdEmpleado');
    }

    public function medico()
    {
        return $this->hasOne(Medico::class, 'IdEmpleado', 'IdEmpleado')->withDefault();
    }

    public function tipoDocumento()
    {
        return $this->belongsTo(DocIdentidad::class, 'idTipoDocumento', 'IdDocIdentidad')->withDefault();
    }

    // public function getNroDocumentoAttribute()
    // {
    //     return trim($this->attributes['DNI']) ?? null;
    // }

    // public function setNroDocumentoAttribute($value)
    // {
    //     $this->attributes['DNI'] = $value;
    // }

    public function getAbreviaturaAttribute()
    {
        $codigo = "";

        $codigo = $codigo . strtoupper(substr($this->ApellidoPaterno, 0, 1));
        $codigo = $codigo . strtoupper(substr($this->ApellidoMaterno, 0, 1));
        //NAMES
        $names =  rtrim(ltrim($this->Nombres));
        $nameArr = explode(" ", $names);
        if (count($nameArr) > 1) {
            $codigo = $codigo . strtoupper(substr($nameArr[0], 0, 1));
            $codigo = $codigo . strtoupper(substr($nameArr[1], 0, 1));
        } else {
            $codigo = $codigo . strtoupper(substr($this->Nombres, 0, 1));
        }

        return $codigo;
    }
    
    public function getUserAbrevAttribute()
    {
        $values[] = explode(' ', $this->Nombres)[0];

        $values[] = " ";

        if ($this->ApellidoPaterno) {
            $values[] = substr($this->ApellidoPaterno, 0, 1);
        }
        if ($this->ApellidoMaterno) {
            $values[] = substr($this->ApellidoMaterno, 0, 1);
        }

        return implode('', $values);
    }

    public function getFullNameAttribute()
    {
        return strtoupper(trim(implode(
            " ",
            [
                $this->ApellidoPaterno,
                $this->ApellidoMaterno,
                $this->Nombres
            ]
        )));
    }

}
