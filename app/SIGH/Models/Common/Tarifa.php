<?php

namespace App\SIGH\SIGHModels\Common;

use App\Models\ModelSIGH;
use App\SIGH\SIGHModels\Maestra\FuenteFinanciamiento;

class Tarifa extends ModelSIGH {

    protected $table = 'FuentesFinanciamientoTarifas';

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'idFuenteFinanciamiento',
        'idTipoFinanciamiento',
    ];

    protected $casts = [
        'idFuenteFinanciamiento' => 'integer',
        'idTipoFinanciamiento' => 'integer',
    ];

    public function fuenteFinanciamiento()
    {
        return $this->belongsTo(FuenteFinanciamiento::class, 'idFuenteFinanciamiento', 'IdFuenteFinanciamiento')->withDefault();
    }

    public function tipoFinanciamiento()
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'idTipoFinanciamiento', 'IdTipoFinanciamiento')->withDefault();
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idTipoFinanciamiento,
                'text'  => $item->TipoFinanciamiento->Descripcion,
                'IdFuenteFinanciamiento'  => $item->idFuenteFinanciamiento,
            ];
        });
    }
}
