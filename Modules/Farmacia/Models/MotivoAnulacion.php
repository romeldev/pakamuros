<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;

class MotivoAnulacion extends ModelSIGH
{
    protected $primaryKey   = "idMotivoAnulacion";
    protected $table = 'farmMotivoAnulacion';

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Motivo')->get()->transform(function ($item) {
            return [
                'value' => $item->idMotivoAnulacion,
                'text'  => $item->Motivo,
                'CodigoMINSA' => $item->CodigoMINSA,
            ];
        });
    }
}
