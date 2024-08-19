<?php

namespace Modules\Laboratorio\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VPruebas extends Model
{
    
    protected $table = 'VPruebas';
    protected $primaryKey = 'IdPrueba';
    protected $fillable = [
        'EsPlantilla',
        'Descripcion',
        'NPruebas',        
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->sortBy(function ($item) {
            return (int) $item->IdPrueba;
        }, SORT_NUMERIC, false)->values()->transform(function ($item) {
            return [
                'value' => $item->IdPrueba,
                'text'  => $item->IdPrueba . '-' . $item->Descripcion,
                'Descripcion'  => $item->Descripcion,
            ];
        });
    } 
}
