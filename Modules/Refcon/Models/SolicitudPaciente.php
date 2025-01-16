<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\Distrito;
use Modules\Refcon\Models\Maestro\Documento;
use Modules\Refcon\Models\Maestro\Sexo;

class SolicitudPaciente extends ModelBase {

    protected $table = 'RefSolicitudesPacientes';

    protected $primaryKey = 'IdSolicitudPaciente';

    public $timestamps = false;

    protected $fillable = [
        'IdSolicitud',
        'IdPaciente',
        'CodigoDocumento',
        'NroDocumento',
        'NroHistoria',
        'ApellidoMaterno',
        'ApellidoPaterno',
        'Nombres',
        'CodigoSexo',
        'FechaNacimiento',
        'Direccion',
        'UbigeoActual',
        'UbigeoReniec',
        'Celular',
    ];

    protected $casts = [
        'IdSolicitud' => 'integer',
        'IdPaciente' => 'integer',
        'FechaNacimiento' => 'datetime',
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente')->withDefault();
    }

    public function distritoActual()
    {
        return $this->belongsTo(Distrito::class, 'UbigeoActual', 'IdDistrito')->withDefault();
    }

    public function distritoReniec()
    {
        return $this->belongsTo(Distrito::class, 'UbigeoReniec', 'IdDistrito')->withDefault();
    }
    
    public function documento()
    {
        return $this->belongsTo(Documento::class, 'CodigoDocumento', 'Codigo')->withDefault();
    }

    public function sexo()
    {
        return $this->belongsTo(Sexo::class, 'CodigoSexo', 'Codigo')->withDefault();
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