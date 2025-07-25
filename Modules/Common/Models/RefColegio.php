<?php

namespace Modules\Common\Models;
use App\Models\ModelBase;


class RefColegio extends ModelBase
{
   
    protected $table = 'RefColegios';

    protected $primaryKey = 'Codigo'; 
    public $incrementing = false;//indica que no es autoinclementable porque se ingresa por el formulario.

    protected $fillable = [
        'Descripcion',
        'Codigo'
    ];
    public $timestamps = false;
    
    protected $casts = [
        'Codigo' => 'string',
    ];

    // Método para Selects: Devuelve value + text
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->Codigo,
                'text'  => $item->Descripcion,
            ];
        });
    } 

    // Método para guardar (crear o actualizar)
    public function saveData($request)
    {
        $this->Codigo = $request->Codigo;
        $this->Descripcion = $request->Descripcion;
        $this->save();

        return $this;
    }

    // Método para eliminar
    public function deleteData()
    {
        $this->delete();
        return true;
    }
}
 