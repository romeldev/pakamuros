<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class Aseguradora extends ModelBase {

    protected $table = 'RefAseguradoras';

    protected $primaryKey = 'IdAseguradora';

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'IdAseguradora',
        'Descripcion',
    ];

    protected $casts = [
        'IdAseguradora' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdAseguradora,
                'text'  => $item->Descripcion,
            ];
        });
    }

    public function tiposSeguro()
    {
        return $this->hasMany(TipoSeguro::class, 'IdAseguradora', 'IdAseguradora');
    }
}

