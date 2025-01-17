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

    const TIPO_REFERENCIA = 1;
    CONST TIPO_ESTABL = 2;
    CONST TIPO_ACOMPANIA = 3;

    CONST TIPO_CONTRAREFERENCIA = 4;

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
    ];

    protected $casts = [
        'IdSolicitud' => 'integer',
        'Tipo' => 'integer',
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

    public function getEdadAttribute()
    {
        $fechaNacimiento = $this->FechaNacimiento;
        $fechaActual = now();
        $diff = $fechaActual->diff($fechaNacimiento);
        $value = "Edad: " . $diff->y . " años, " . $diff->m . " meses y " . $diff->d . " días";
        return $value;
    }
}