<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class CajaTurno extends ModelSIGH
{
    protected $table = 'SIGH.dbo.CajaTurno'; // Asegúrate de que el nombre de la tabla sea correcto

    protected $connection = 'sigh';
    protected $primaryKey = 'IdTurno';

    protected $fillable = [

        'IdTurno',
        'Descripcion'
    ];

    protected $casts = [
        'IdTurno' => 'integer',
        // 'Descripcion'  => 'integer',
    ];

    public $incrementing = false; // No es autoincrementable
    public $timestamps = false; // Si no estás usando timestamps

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTurno,
                'text'  => $item->Descripcion,


            ];
        });
    }
    public function saveData($request)
    {
        $this->IdTurno = $request->IdTurno;
        // Asigna la descripción al modelo
        $this->Descripcion = $request->Descripcion;

        // Guarda el modelo (esto maneja tanto la creación como la actualización)
        $this->save();

        return $this;
    }
    public function deleteData(){
        return $this->delete();
    }
}
