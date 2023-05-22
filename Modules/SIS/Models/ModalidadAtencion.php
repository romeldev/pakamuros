<?php

namespace Modules\SIS\Models;

use App\Models\ModelSIS;

class ModalidadAtencion extends ModelSIS {

    protected $table = 'a_modalidadatencion';

    protected $primaryKey =  'mod_IdModalidad';

    public $incrementing = false;

    protected $fillable = [
        'mod_Descripcion',
        'mod_IdEstado',
    ];

    protected $casts = [
        'mod_IdModalidad' => 'integer',
        'mod_IdEstado' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->mod_IdModalidad,
                'text'  => $item->mod_Descripcion,
            ];
        });
    }
}
