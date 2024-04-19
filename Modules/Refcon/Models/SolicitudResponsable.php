<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class SolicitudResponsable extends ModelBase {

    protected $table = 'RefSolicitudesResponsables';

    protected $primaryKey = 'IdSolicitudResponsable';

    public $timestamps = false;

    const TIPO_REFERENCIA = 1;
    CONST TIPO_ESTABL = 2;
    CONST TIPO_ACOMPANIA = 3;

    CONST TIPO_CONTRAREFERENCIA = 4;

    protected $fillable = [
        'Tipo',
        'IdSolicitud',
        'IdEmpleado',
        'IdTipoDocumento',
        'NroDocumento',
        'ApellidoPaterno',
        'ApellidoMaterno',
        'Nombres',
        'IdProfesion',
        'IdColegio',
        'IdTipoSexo',
        'FechaNacimiento',
    ];

    protected $casts = [
        'Tipo' => 'integer',
        'IdSolicitud' => 'integer',
        'IdEmpleado' => 'integer',
        'IdTipoDocumento' => 'integer',
        'IdProfesion' => 'integer',
        'IdColegio' => 'integer',
        'IdTipoSexo' => 'integer',
        'FechaNacimiento' => 'datetime',
    ];

    public function tipoSexo()
    {
        return $this->belongsTo(TipoSexo::class, 'IdTipoSexo', 'IdTipoSexo')->withDefault();
    }

    public function profesion()
    {
        return $this->belongsTo(Profesion::class, 'IdProfesion', 'IdProfesion')->withDefault();
    }

    public function colegio()
    {
        return $this->belongsTo(Colegio::class, 'IdColegio', 'IdColegio')->withDefault();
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

