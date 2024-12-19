<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class TipoArea extends ModelSIGH
{
    protected $table = 'SIGH.dbo.TipoArea'; // Asegúrate de que el nombre de la tabla sea correcto

    protected $connection = 'sigh';
    protected $primaryKey = 'IdTipoArea';

    protected $fillable = [

        'Descripcion',
        'Estado',
        'Nivel'
    ];

    protected $casts = [
        'IdTipoArea' => 'integer',
        'Estado' => 'boolean',
        'Nivel'  => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'IdTipoArea' => $item->IdTipoArea,
                'Descripcion' => $item->Nivel . ' - ' . $item->Descripcion,

            ];
        });
    }
    public function saveData($request)
    {
        // Asigna la descripción al modelo
        $this->Descripcion = $request->Descripcion;
        $this->Estado = $request->Estado;
        $this->Nivel = $request->Nivel;

        // Guarda el modelo (esto maneja tanto la creación como la actualización)
        $this->save();

        return $this;
    }
    public function deleteData(){
        return $this->delete();
    }
}
