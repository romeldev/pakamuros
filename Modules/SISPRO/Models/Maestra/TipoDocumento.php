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

    const DNI = 1;
    const CE = 3;
    const SIN_DNI = 2;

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
