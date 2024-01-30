<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class ReferenciaResponsable extends ModelBase {

    protected $table = 'RefReferenciasResponsables';

    protected $primaryKey = 'IdReferenciaResponsable';

    public $timestamps = false;

    const TIPO_REFERENCIA = 1;
    CONST TIPO_ESTABL = 2;
    CONST TIPO_ACOMPANIA = 3;

    protected $fillable = [
        'Tipo',
        'IdReferencia',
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
        'IdReferencia' => 'integer',
        'IdEmpleado' => 'integer',
        'IdTipoDocumento' => 'integer',
        'IdProfesion' => 'integer',
        'IdColegio' => 'integer',
        'IdTipoSexo' => 'integer',
        'FechaNacimiento' => 'datetime',
    ];

    public function getTramaAttribute()
    {
        return [
            'apelmatacomp' => $this->name,
            'apelpatacomp' => $this->name,
            'fechanacacomp' => $this->name,
            'idcolegioacomp' => $this->name,
            'idprofesionacomp' => $this->name,
            'idsexoacomp' => $this->name,
            'idtipodocacmop' => $this->name,
            'nombperacomp' => $this->name,
            'numdocacomp' => $this->name,
        ];
    }
}

