<?php

namespace App\SIGH\SIGHMaster;

use App\Models\ModelSIGH;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrigenAtencion extends ModelSIGH {

    protected $table = 'TiposOrigenAtencion';

    protected $primaryKey = 'IdOrigenAtencion';

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'IdTipoServicio',
        'TipoServicioHosp',
        'id_origenAseguradoSIS',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdOrigenAtencion,
                'text'  => $item->Descripcion
            ];
        });
    }
}
