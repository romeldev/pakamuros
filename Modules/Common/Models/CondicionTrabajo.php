<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model;

class CondicionTrabajo extends Model
{
    protected $table = 'condicion_trabajo'; // Asegúrate de que el nombre de la tabla sea correcto

    protected $primaryKey = 'idCondicion';

    protected $fillable = ['descripcion'];



    public $timestamps = false; // Si no estás usando timestamps

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idCondicion,
                'text'  => $item->descripcion


            ];
        });
    }
    public function saveData($request)
    {
        // Asigna la descripción al modelo
        $this->descripcion = $request->descripcion;

        // Guarda el modelo (esto maneja tanto la creación como la actualización)
        $this->save();

        return $this;
    }

    // public function deleteData(){
    //     return $this->forceDelete();
    // }

}
