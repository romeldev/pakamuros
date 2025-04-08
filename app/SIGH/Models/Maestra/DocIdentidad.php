<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;
use Modules\Caja\Models\FactIdenDoc;

class DocIdentidad extends ModelSIGH {

    protected $table = 'TiposDocIdentidad';

    protected $primaryKey = 'IdDocIdentidad';

    const DNI = 1;
    const CARNET_EXT = 2;
    const SIN_DOCUMENTO = 0;

    protected $fillable = [
        'Descripcion',
        'CodigoSUNASA',
        'CodigoHIS',
        'CodigoSIS',
        'CodigoRefcon',
        'CodigoDiabetes',
    ];

    protected $casts = [
        'IdDocIdentidad' => 'integer',
        'CodigoSIS' => 'integer',
        'CodigoRefcon' => 'string',

        
        'CodigoHIS' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDocIdentidad,
                'text'  => $item->Descripcion,
                'codigoSis' => $item->CodigoSIS
            ];
        });
    }

    public function documentoFact()
    {
        return $this->hasOne(FactIdenDoc::class, 'sigh_doc_id', 'IdDocIdentidad')->withDefault();
    }
}
