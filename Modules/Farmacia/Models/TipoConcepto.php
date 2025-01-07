<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use Modules\Farmacia\Models\RelMod;

class TipoConcepto extends ModelSIGH
{
    protected $primaryKey   = "idTipoConcepto";
    protected $table        = 'farmTipoConceptos';
    public $incrementing = false;

    protected $fillable = [
        'codigoMINSA',
        'Concepto',
    ];

    protected $casts = [
        'idTipoConcepto' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Concepto')->get()->transform(function ($item) {
            return [
                'value' => $item->idTipoConcepto,
                'text'  => $item->Concepto
            ];
        });
    }

    public function relMod(){
        return $this->hasOne(RelMod::class, 'ConceptoCodigo', 'codigoMINSA');
    }
}
