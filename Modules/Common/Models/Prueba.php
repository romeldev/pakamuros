<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class Prueba extends ModelSIGH
{
    protected $table = 'SIGH.dbo.Prueba'; // Asegúrate de que el nombre de la tabla sea correcto

    protected $connection = 'sigh';
    protected $primaryKey = 'IdPrueba';

    protected $fillable = [

        'Descripcion',
        'FechaRegistro'
    ];

    protected $casts = [
        'IdPrueba' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'IdPrueba' => $item->IdPrueba,
                'Descripcion'  => $item->Descripcion,
            ];
        });
    }
    public function saveData($request)
    {
        // Asigna la descripción al modelo
        $this->Descripcion = $request->Descripcion;
        $this->FechaRegistro = $request->FechaRegistro;

        // Guarda el modelo (esto maneja tanto la creación como la actualización)
        $this->save();

        return $this;
    }
    public function deleteData(){
        return $this->delete();
    }
}
