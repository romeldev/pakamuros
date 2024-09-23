<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class TipoComprobante extends ModelSIGH
{
    protected $table = 'SIGH.dbo.CajaTiposComprobante'; // Asegúrate de que el nombre de la tabla sea correcto
    protected $connection = 'sigh';
    protected $primaryKey = 'IdTipoComprobante';

    protected $fillable = [
        'IdTipoComprobante',
        'Descripcion'
    ];

    protected $casts = [
        'IdTipoComprobante' => 'integer',
        // 'Descripcion'  => 'integer',
    ];
    public $incrementing = false; // No es autoincrementable
    public $timestamps = false; // Si no estás usando timestamps

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoComprobante,
                'text'  => $item->Descripcion,


            ];
        });
    }
    public function saveData($request)
    {
        // Asigna la descripción al modelo
        $this->IdTipoComprobante = $request->IdTipoComprobante;
        $this->Descripcion = $request->Descripcion;

        // Guarda el modelo (esto maneja tanto la creación como la actualización)
        $this->save();

        return $this;
    }

    public function deleteData(){
        return $this->delete();
    }

    public function cajaCaja()
    {
        return $this->hasMany(CajaCaja::class, 'IdTipoComprobante', 'id');
    }

    public function numeroDocumento()
    {
        return $this->hasMany(NumeroDocumento::class, 'IdTipoComprobante', 'id');
    }

}
