<?php

namespace App\Models\Farmacia;

use Illuminate\Database\Eloquent\Model;

class FarmTipoSalidaBienInsumo extends Model
{
    protected $primaryKey   = "idTipoSalidaBienInsumo";
    protected $connection   = "sqlsrv_sigh";
    protected $table = 'farmTipoSalidaBienInsumo';
    public $incrementing = false;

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
