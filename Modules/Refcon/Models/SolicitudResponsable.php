<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;
use Modules\Refcon\Models\Maestro\Colegio;
use Modules\Refcon\Models\Maestro\Profesion;
use Modules\Refcon\Models\Maestro\Documento;
use Modules\Refcon\Models\Maestro\Sexo;

class SolicitudResponsable extends ModelBase {

    protected $table = 'RefSolicitudesResponsables';

    protected $primaryKey = 'IdSolicitudResponsable';

    public $timestamps = false;

    const TIPO_REFERENCIA = 'R';
    const TIPO_CONTRAREFERENCIA = 'C';
    const TIPO_ACOMPANIA = 'A';
    const TIPO_ESTABLECIMIENTO = 'E';
    const TIPO_REGISTRO = 'U';
    const TIPO_TUTOR = 'T';

    protected $fillable = [
        'IdSolicitud',
        'Tipo',
        'IdEmpleado',
        'CodigoDocumento',
        'NroDocumento',
        'ApellidoPaterno',
        'ApellidoMaterno',
        'Nombres',
        'CodigoProfesion',
        'CodigoColegio',
        'CodigoSexo',
        'FechaNacimiento',
        'Celular',
    ];

    protected $casts = [
        'IdSolicitud' => 'integer',
        'Tipo' => 'string',
        'IdEmpleado' => 'integer',
        'FechaNacimiento' => 'datetime',
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado')->withDefault();
    }

    public function documento()
    {
        return $this->belongsTo(Documento::class, 'CodigoDocumento', 'Codigo')->withDefault();
    }

    public function sexo()
    {
        return $this->belongsTo(Sexo::class, 'CodigoSexo', 'Codigo')->withDefault();
    }

    public function profesion()
    {
        return $this->belongsTo(Profesion::class, 'CodigoProfesion', 'Codigo')->withDefault();
    }

    public function colegio()
    {
        return $this->belongsTo(Colegio::class, 'CodigoColegio', 'Codigo')->withDefault();
    }

    public function getApellidosNombresAttribute()
    {
        return trim(implode(" ", [
            $this->ApellidoPaterno,
            $this->ApellidoMaterno,
            $this->Nombres,
        ]));
    }

    public function getNombresApellidosAttribute()
    {
        return trim(implode(" ", [
            $this->Nombres,
            $this->ApellidoPaterno,
            $this->ApellidoMaterno,
        ]));
    }

    public function getEdadAttribute()
    {
        $fechaNacimiento = $this->FechaNacimiento;
        $fechaActual = now();
        $diff = $fechaActual->diff($fechaNacimiento);
        $value = "Edad: " . $diff->y . " años, " . $diff->m . " meses y " . $diff->d . " días";
        return $value;
    }
}