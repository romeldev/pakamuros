<?php

namespace Modules\Common\Models;
use App\Models\ModelSIGH;

class UpsHis extends ModelSIGH
{
  protected $table = 'SISJAEN.dbo.HisUps';
    protected $primaryKey = 'Id';
    protected $fillable = [
        'Denominacion',
        'Codigo',
    ];

    protected $casts = [
        'Codigo' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Denominacion')->get()->transform(function ($item) {
            return [
                'value' => $item->Id,
                'text'  => $item->Codigo . ' - ' . $item->Denominacion,
            ];
        });
    }

    public function upshisServicio()
    {                                         //FK del modelo SERVICIOS
        return $this->hasMany(Servicio::class, 'IdUpsHis', 'Id');
    }
}
