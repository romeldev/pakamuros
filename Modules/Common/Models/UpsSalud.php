<?php

namespace Modules\Common\Models;
use App\Models\ModelSIGH;


class UpsSalud extends ModelSIGH
{

    protected $table = 'sigh.dbo.ServicioCatalogo';

    protected $primaryKey = 'IdServicioCatalogo'; 
    
    protected $fillable = [
        'Denominacion',
        'CodigoSuSalud',
        'Servicio'
    ];

    protected $casts = [
        'IdServicioCatalogo' => 'integer',
    ];

    // Método para Selects: Devuelve value + text
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdServicioCatalogo,
                'text'  => $item->Denominacion,
            ];
        });
    }

     // Método para guardar (crear o actualizar)
    public function saveData($request)
    {
        $this->Denominacion = $request->Denominacion;
        $this->CodigoSuSalud = $request->CodigoSuSalud;
        $this->Servicio = $request->Servicio;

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
