<?php

namespace Modules\Common\Models;
use App\Models\ModelBase;

class Agrupacion extends ModelBase 
{
    protected $table = 'AgrupacionServicio';
    protected $primaryKey = 'IdAgrupacion';

    protected $fillable = [
        'Abreviatura',
        'Nombre',
    ];
    
     protected $casts = [
        'IdAgrupacion' => 'integer',
    ];

    // metodo para Selects: Devuelve value + text for metadata
    public function scopeDisplaySelect($builder)
    {
      return $builder->get()->transform(function ($item) {
          return [
              'value' => $item->IdAgrupacion,
              'text'  => $item->Abreviatura . ' - ' . $item->Nombre,
          ];
      });
    }

    // Método para guardar (crear o actualizar)
    public function saveData($request)
    {
        $this->Abreviatura = $request->Abreviatura;
        $this->Nombre = $request->Nombre;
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
