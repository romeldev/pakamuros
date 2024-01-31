<?php

namespace App\Models\Farmacia;

use Illuminate\Database\Eloquent\Model;

class FarmAlmacen extends Model
{
    protected $primaryKey   = "idAlmacen";
    protected $connection   = "sqlsrv_sigh";
    protected $table = 'farmAlmacen';
    public $incrementing = false;

    protected $casts = [
        "idAlmacen"         => "integer",
        "idEstado"          => "integer",
        "idTipoLocales"     => "string",
        "idTipoSuministro"  => "integer",
        "regenerarDias"     => "integer",
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('descripcion')
        ->get()
        ->transform(function ($item) {
            return [
                'value'         => $item->idAlmacen,
                'text'          => $item->descripcion,
                'TipoAlmacen'   => $item->idTipoLocales,
                'TipoSuministro'=> $item->idTipoSuministro,
            ];
        });
    }
}
