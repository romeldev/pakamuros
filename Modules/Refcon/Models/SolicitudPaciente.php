<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Maestra\Distrito;

class SolicitudPaciente extends ModelBase {

    protected $table = 'RefSolicitudesPacientes';

    protected $primaryKey = 'IdSolicitudPaciente';

    public $timestamps = false;

    protected $fillable = [
        'IdSolicitud',
        'IdPaciente',
        'IdTipoDocumento',
        'NroDocumento',
        'NroHistoria',
        'ApellidoMaterno',
        'ApellidoPaterno',
        'Nombres',
        'IdTipoSexo',
        'FechaNacimiento',
        'Direccion',
        'IdDistritoActual',
        'IdDistritoReniec',
        'Celular',
    ];

    protected $casts = [
        'IdSolicitud' => 'integer',
        'IdPaciente' => 'integer',
        'IdTipoDocumento' => 'integer',
        'IdTipoSexo' => 'integer',
        'FechaNacimiento' => 'date',
        'IdDistritoActual' => 'integer',
        'IdDistritoReniec' => 'integer',
    ];

    public function distritoActual()
    {
        return $this->belongsTo(Distrito::class, 'IdDistritoActual', 'IdDistrito')->withDefault();
    }

    public function distritoReniec()
    {
        return $this->belongsTo(Distrito::class, 'IdDistritoReniec', 'IdDistrito')->withDefault();
    }

    public function tipoSexo()
    {
        return $this->belongsTo(TipoSexo::class, 'IdTipoSexo', 'IdTipoSexo')->withDefault();
    }

    public function tipoDocumento()
    {
        return $this->belongsTo(TipoDocumento::class, 'IdTipoDocumento', 'IdTipoDocumento')->withDefault();
    }


    public function getDistritoReniecDescripcionAttribute()
    {
        $value = $this->DistritoReniec->Nombre.'/'.$this->DistritoReniec->Provincia->Nombre.'/'.$this->DistritoReniec->Provincia->Departamento->Nombre;
        return strtoupper($value);
    }
    public function getDistritoActualDescripcionAttribute()
    {
        $value = $this->DistritoActual->Nombre.'/'.$this->DistritoActual->Provincia->Nombre.'/'.$this->DistritoActual->Provincia->Departamento->Nombre;
        return strtoupper($value);
    }

    public function getApellidosNombresAttribute()
    {
        return trim(implode(" ", [
            $this->ApellidoPaterno,
            $this->ApellidoMaterno,
            $this->Nombres,
        ]));
    }

    public function getEdadTextDetailAttribute()
    {
        $fechaNacimiento = $this->FechaNacimiento;
        $fecha = $this->FechaHora;
        $edad = $fechaNacimiento->diff($fecha);
        $edadText = '';
        if ($edad->y > 0) {
            $edadText .= $edad->y . ' Año(s) ';
        }
        if ($edad->m > 0) {
            $edadText .= $edad->m . ' Mes(es) ';
        }
        if ($edad->d > 0) {
            $edadText .= $edad->d . ' día(s) ';
        }
        return trim($edadText);
    }

}

