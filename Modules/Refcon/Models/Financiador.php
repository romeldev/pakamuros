<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class Financiador extends ModelBase {

    protected $table = 'RefFinanciadores';

    protected $primaryKey = 'IdFinanciador';

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'IdFinanciador',
        'Descripcion',
    ];

    protected $casts = [
        'IdFinanciador' => 'integer',
    ];

    const SIS = 2;

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdFinanciador,
                'text'  => $item->Descripcion,
            ];
        });
    }

    public function tiposSeguro()
    {
        return $this->hasMany(TipoSeguro::class, 'IdAseguradora', 'IdAseguradora');
    }
}

