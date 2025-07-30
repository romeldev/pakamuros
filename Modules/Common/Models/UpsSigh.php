<?php

namespace Modules\Common\Models;
use App\Models\ModelSIGH;

class UpsSigh extends ModelSIGH
{
    protected $table = 'sigh.dbo.ups';
    protected $primaryKey = 'IdUps';

    protected $fillable = [
        'Denominacion',
        'CodigoSuSalud'
    ];
    
   protected $casts = [
        'IdUps' => 'integer',
    ];

     // Método para Selects: Devuelve value + text
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdUps,
                'text'  => $item->Denominacion,
            ];
        });
    }

     // Método para guardar (crear o actualizar)
    public function saveData($request)
    {
        $this->Denominacion = $request->Denominacion;
        $this->CodigoSuSalud = $request->CodigoSuSalud;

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
