<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class CamasConVentilador extends ModelSIGH
{
    protected $table = 'SIGH.dbo.CamasConVentilador'; // Asegúrate de que el nombre de la tabla sea correcto

    protected $connection = 'sigh';
    protected $primaryKey = 'IdCamasConVentilador';

    protected $fillable = [
        'Siglas',
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdCamasConVentilador,
                'text'  => $item->Descripcion,
                'siglas'  => $item->Siglas,
            ];
        });
    }

    public function saveData($request)
    {
        // Asigna la descripción al modelo
        $this->IdCamasConVentilador = $request->IdCamasConVentilador;
        $this->Descripcion = $request->Descripcion;
        // Guarda el modelo (esto maneja tanto la creación como la actualización)
        $this->save();

        return $this;
    }
}
