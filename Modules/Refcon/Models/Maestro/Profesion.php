<?php

namespace Modules\Refcon\Models\Maestro;

class Profesion extends _ModelMaestroRefcon {

    protected $table = 'RefProfesiones';

    protected $fillable = [
        'Descripcion',
        'CodigoColegio',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->Codigo,
                'text'  => $item->Descripcion,
            ];
        });
    }

    public function colegio()
    {
        return $this->belongsTo(Colegio::class, 'CodigoColegio', 'Codigo')->withDefault();
    }
}

