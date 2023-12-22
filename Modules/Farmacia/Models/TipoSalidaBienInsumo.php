<?php

namespace Modules\Farmacia\Models;

use Illuminate\Database\Eloquent\Model;

class TipoSalidaBienInsumo extends Model
{
    protected $primaryKey   = "idTipoSalidaBienInsumo";
    protected $connection   = "sqlsrv_sigh";
    protected $table = 'farmTipoSalidaBienInsumo';
    public $incrementing = false;


    protected $fillable = [
        "tipo",
    ];

    protected $casts = [
        "idTipoSalidaBienInsumo" => "integer",
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('tipo')->get()->transform(function ($item) {
            return [
                'value' => $item->idTipoSalidaBienInsumo,
                'text'  => $item->tipo
            ];
        });
    }
}
