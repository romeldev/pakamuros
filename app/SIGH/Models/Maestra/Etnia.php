<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class Etnia extends ModelSIGH {

    protected $table = 'HIS_tabEtnia';

    protected $primaryKey = 'codetni';

    protected $fillable = [
        'desetni',
        'codgen',
        'etnias',
    ];

    protected $casts = [
        'codetni' => 'integer'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->codetni,
                'text'  => trim($item->desetni)
            ];
        });
    }
}
