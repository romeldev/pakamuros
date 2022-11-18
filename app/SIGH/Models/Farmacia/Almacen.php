<?php

namespace App\SIGH\Models\Farmacia;

use App\Models\ModelSIGH;

class Almacen extends ModelSIGH {

    protected $table = 'farmAlmacen';

    protected $primaryKey = 'idAlmacen';

    protected $fillable = [
        'descripcion',
        'idTipoLocales',
        'idTipoSuministro',
        'idEstado',
        'codigoSISMED',
        'regenerarDias',
        'regenerarHora',
        'regenerarEstado',
    ];

    protected $casts = [
        'idEstado' => 'boolean',
        'idTipoLocales' => 'integer',
        'idTipoSuministro' => 'integer',
        'idEstado' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idAlmacen,
                'text'  => $item->descripcion
            ];
        });
    }

    public function saldos()
    {
        return $this->hasMany(Saldo::class, 'idAlmacen', 'idAlmacen');
    }

}
