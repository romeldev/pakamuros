<?php

namespace App\Models\Admision;

use App\Models\ModelSIGH;
use Modules\Caja\Models\FactIdenDoc;

class TipoDocIdentidad extends ModelSIGH
{
    protected $table = 'TiposDocIdentidad';
    protected $primaryKey = 'IdDocIdentidad';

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
        'CodigoRefcon' => 'integer',
        'CodigoDiabetes' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'  => $item->IdDocIdentidad,
                'text'   => $item->Descripcion
            ];
        });
    }

    public static function DisplayCaja()
    {
        return [
            ['id' => 1, 'value' => '1', 'text' => 'DNI', 'length' => 8, 'lengExacto' => true, 'type' => 'number'],
            ['id' => 2, 'value' => '4', 'text' => 'CARNET EXTRANJERIA', 'length' => 12, 'lengExacto' => false, 'type' => 'text'],
            ['id' => null, 'value' => '6', 'text' => 'RUC', 'length' => 11, 'lengExacto' => true, 'type' => 'number'],
            ['id' => 3, 'value' => '7', 'text' => 'PASAPORTE', 'length' => 12, 'lengExacto' => false, 'type' => 'text'],
            ['id' => null, 'value' => '0', 'text' => 'PART.NACIMIENTO', 'length' => 15, 'lengExacto' => false, 'type' => 'text'],
        ];
    }

    public function documentoFact()
    {
        return $this->hasOne(FactIdenDoc::class, 'sigh_doc_id', 'IdDocIdentidad');
    }
}
