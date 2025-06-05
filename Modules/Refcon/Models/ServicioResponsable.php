<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;
use Modules\Refcon\Models\Maestro\Colegio;
use Modules\Refcon\Models\Maestro\Profesion;
use Modules\Refcon\Models\Maestro\Documento;
use Modules\Refcon\Models\Maestro\Sexo;

class ServicioResponsable extends ModelBase {

    protected $table = 'RefServicioResponsables';

    protected $primaryKey = 'IdServicioResponsable';

    public $timestamps = false;

    const TIPO_MEDICO = 'M';
    const TIPO_REGISTRO = 'U';

    const SERVICIO_RECIBIR_CITA = 'RECIBIR_CITA';
    const SERVICIO_RECIBIR_REFERENCIA_PACIENTE = 'RECIBIR_REFERENCIA_PACIENTE';

    protected $fillable = [
        'IdServicio',
        'Servicio',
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
        'IdServicio' => 'integer',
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


}