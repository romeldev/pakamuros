<?php

namespace Modules\His\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;

class HisFinanciador extends ModelSIGH
{
    protected $table = 'HIS_Financiador';
    protected $primaryKey   = "IdCodigoFinancHis";
    public $timestamps      = false;

    protected $fillable = [
        "DescripcionFinancHis",
        "IdFuenteFinanciamiento",
    ];

    public $casts = [
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdCodigoFinancHis,
                'text'  => $item->DescripcionFinancHis,
            ];
        });
    }

    public function fuenteFinanciamiento()
    {
        return $this->belongsTo(FuenteFinanciamiento::class, 'IdFuenteFinanciamiento', 'IdFuenteFinanciamiento');
    }



}
