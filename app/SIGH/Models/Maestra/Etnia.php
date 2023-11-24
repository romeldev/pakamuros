<?php

namespace App\SIGH\Models\Maestra;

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

    public $appends = [
        'nombre'
    ];

    public function getNombreAttribute()
    {
        return trim($this->attributes['etnias']);
    }

    public function getDescripcionAttribute()
    {
        return $this->attributes['etnias']===null? null: trim($this->attributes['etnias']);
    }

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
