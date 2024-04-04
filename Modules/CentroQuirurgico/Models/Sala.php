<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class Sala extends ModelBase
{
    protected $table = 'cqx_salas';

    public $primaryKey = 'IdSala';

    public $timestamps = false;

    protected $fillable = [
        'Nombre',
        'IdTipoServicio',
    ];

    protected $casts = [
        'IdTipoServicio' => 'integer',
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->get()->transform(function ($row) {
            return [
                'value' => $row->IdSala,
                'text' =>  $row->Nombre,
                'IdTipoServicio' =>  $row->IdTipoServicio
            ];
        });
    }
}
