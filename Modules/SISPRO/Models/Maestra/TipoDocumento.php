<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class TipoDocumento extends ModelSISPRO
{
    protected $table = 'm_tipos_documentos';

    protected $primaryKey =  'IdTipoDocumento';

    protected $fillable = [
        'Descripcion'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoDocumento,
                'text'  => $item->Descripcion
            ];
        });
    }
}
