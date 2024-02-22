<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class ReferenciaDiagnostico extends ModelBase {

    protected $table = 'RefReferenciasDiagnosticos';

    protected $primaryKey = 'IdReferenciaDiagnostico';

    public $timestamps = false;

    protected $fillable = [
        'IdReferencia',
        'Codigo',
        'IdTipoDx',
        'NumeroDx',
    ];

    protected $casts = [
        'IdReferencia' => 'integer',
        'IdTipoDx' => 'integer',
        'NumeroDx' => 'integer',
    ];

    public function diagnostico()
    {
        return $this->hasOne(CatalogoDiagnostico::class, 'CodigoSinPto', 'Codigo')->withDefault();
    }

    public function TipoDx()
    {
        return $this->belongsTo(TipoDx::class, 'IdTipoDx', 'IdTipoDx')->withDefault();
    }
}

