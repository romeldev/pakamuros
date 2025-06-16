<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class CamasConOxigeno extends ModelSIGH
{
    protected $table = 'SIGH.dbo.CamasConOxigeno'; // Asegúrate de que el nombre de la tabla sea correcto

    protected $connection = 'sigh';
    protected $primaryKey = 'IdCamasConOxigeno';

    protected $fillable = [
        'IdCamasConOxigeno',
        'Siglas',
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdCamasConOxigeno,
                'text'  => $item->Descripcion,
                'siglas'  => $item->Siglas,
            ];
        });
    }

    public function saveData($request)
    {
        // Asigna la descripción al modelo
        $this->IdCamasConOxigeno = $request->IdCamasConOxigeno;
        $this->Descripcion = $request->Descripcion;
        // Guarda el modelo (esto maneja tanto la creación como la actualización)
        $this->save();

        return $this;
    }
}
