<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class CondicionTrabajo extends ModelSIGH
{
    protected $table = 'SIGH.dbo.TiposCondicionTrabajo'; // Asegúrate de que el nombre de la tabla sea correcto

    protected $primaryKey = 'IdCondicionTrabajo';

    protected $fillable = ['Descripcion', 'IdCondicionHis'];



    public $timestamps = false; // Si no estás usando timestamps

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdCondicionTrabajo,
                'text'  => $item->Descripcion


            ];
        });
    }
    public function saveData($request)
    {
        // Asigna la descripción al modelo
        $this->Descripcion = $request->Descripcion;
        $this->IdCondicionHis = $request->IdCondicionHis;

        // Guarda el modelo (esto maneja tanto la creación como la actualización)
        $this->save();

        return $this;
    }

    // public function deleteData(){
    //     return $this->forceDelete();
    // }

}
