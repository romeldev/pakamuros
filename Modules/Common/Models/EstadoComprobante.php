<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class EstadoComprobante extends ModelSIGH
{
    protected $table = 'SIGH.dbo.CajaEstadosComprobante'; // Asegúrate de que el nombre de la tabla sea correcto
    protected $connection = 'sigh';
    protected $primaryKey = 'IdEstadoComprobante';

    protected $fillable = [

        'Descripcion'
    ];



    protected $casts = [
        'IdEstadoComprobante' => 'integer',
        // 'Descripcion'  => 'integer',
    ];

    public $timestamps = false; // Si no estás usando timestamps

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEstadoComprobante,
                'text'  => $item->Descripcion,
            ];
        });
    }
    public function saveData($request)
    {
        // Asigna la descripción al modelo
        $this->Descripcion = $request->Descripcion;

        // Guarda el modelo (esto maneja tanto la creación como la actualización)
        $this->save();

        return $this;
    }
    public function deleteData()
    {
        $this->delete();
        return true;
    }
}
