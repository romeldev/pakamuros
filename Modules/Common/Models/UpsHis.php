<?php

namespace Modules\Common\Models;
use App\Models\ModelSIGH;
use Illuminate\Database\Eloquent\Model;

class UpsHis extends ModelSIGH
{
  protected $table = 'SISJAEN.dbo.HisUps';
    protected $primaryKey = 'Id';
    protected $fillable = [
        'Denominacion',
        'Codigo',
    ];

    protected $casts = [
        // 'Denominacion' => 'string',
        'Codigo' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Denominacion')->get()->transform(function ($item) {
            return [
                'value' => $item->Id,
                // 'text'  => $item->Denominacion,
                'text'  => $item->Codigo . ' - ' . $item->Denominacion,
            ];
        });
    }

    public function upshisServicio()
    {                                         //FK del modelo SERVICIOS
        return $this->hasMany(Servicio::class, 'IdUpsHis', 'Id');
    }
}
