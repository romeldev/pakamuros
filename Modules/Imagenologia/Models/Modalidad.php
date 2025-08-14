<?php

namespace Modules\Imagenologia\Models;

use App\Models\ModelSIGH;

class Modalidad extends ModelSIGH
{
    protected $table = "RISModalidades";
    public $incrementing    = true;
    protected $primaryKey   = "IdModalidad";

    protected $fillable = [
        'IdCentro',
        'Nombre',
        'Sala',
        'Activo',
        'IdTipoModalidad',
        'TituloAE',
        'DicomMWLCompatible',
    ];

    public function scopeDisplaySelect($builder)
    {
        $items = $builder->with(["TipoModalidad", "Centro"])->get();
        $items = $items->sortBy("TipoModalidad.TipoModalidad");
        $grouped = $items->groupBy(function ($item) {
            return $item->TipoModalidad->TipoModalidad;
        });
        $options = [];
        foreach ($grouped as $key => $group) {
            $options[] = ['header' => $key];
            foreach ($group as $item) {
                $options[] = [
                    'value' => $item->IdModalidad,
                    'text'  => $item->Nombre . ' - ' . $item->Centro->Nombre,
                    'disabled' => !$item->Activo,
                ];
            }
        }
        return $options;
    }

    public function centro()
    {
        return $this->belongsTo(Centro::class, 'IdCentro')->withDefault();
    }

    public function tipoModalidad()
    {
        return $this->belongsTo(TipoModalidad::class, 'IdTipoModalidad')->withDefault();
    }
}
