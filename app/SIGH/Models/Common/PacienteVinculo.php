<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelBase;

class PacienteVinculo extends ModelBase {

    protected $table = 'PacienteVinculos';

    protected $primaryKey = 'IdPacienteVinculo';

    protected $fillable = [
        'IdPaciente',
        'IdVinculoRol',
        'IdParentesco',
        'IdTipoDoc',
        'NroDocumento',
        'ApellidoPaterno',
        'ApellidoMaterno',
        'Nombres',
        'Telefono',
        'Email',
        'IdDistrito',
        'Direccion',
        'Activo',
    ];

    protected $casts = [
        'IdPaciente' => 'integer',
        'IdVinculoRol' => 'integer',
        'IdParentesco' => 'integer',
        'IdTipoDoc' => 'integer',
        'IdDistrito' => 'integer',
        'Activo' => 'boolean',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdVinculoRol,
                'text'  => $item->Descripcion
            ];
        });
    }

}
