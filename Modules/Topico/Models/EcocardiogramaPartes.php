<?php

namespace Modules\Topico\Models;

use App\Models\ModelSIGH;

class EcocardiogramaPartes extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.TopicoEcocardiogramaPartes';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdEcocardiogramaPartes';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = false;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdEcocardiograma',
        'Zona',
        'Comentario',
        'Nombre',
        'Numero',
    ];

    protected $casts = [
        'IdEcocardiograma' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEcocardiograma,
                'text'  => $item->Nombre
            ];
        });
    }

    public function ecocardiograma()
    {                                                   //actual            pk de la otra tabla
        return $this->belongsTo(EcocardiogramaTopico::class, 'IdEcocardiograma', 'IdEcocardiograma');
    }
}