<?php

namespace Modules\His\Models;

use App\Models\ModelBase;
use Illuminate\Database\Eloquent\Builder;

class ActividadHis extends ModelBase
{
    protected $table = 'SISJAEN.dbo.ActividadesHis';
    protected $primaryKey   = "IdActividadHis";
    public $timestamps      = false;

    protected $fillable = [
        "Codigo",
        "Descripcion",
        "Tipo",
        "TipoDescripcion",
        "Estado"
    ];

    public $casts = [
        "Estado" => 'boolean',
    ];

    protected static function booted()
    {
        static::addGlobalScope('estado_true', function (Builder $builder) {
            $builder->where('Estado', true);
        });
    }

}
