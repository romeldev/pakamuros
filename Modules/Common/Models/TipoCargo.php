<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class TipoCargo extends ModelSIGH
{
    protected $table = 'SIGH.dbo.TiposCargo'; // Asegúrate de que el nombre de la tabla sea correcto

    protected $connection = 'sigh';
    protected $primaryKey = 'idTipoCargo';

    protected $fillable = [

        'Cargo',
    ];

    protected $casts = [
        'idTipoCargo' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'idTipoCargo' => $item->idTipoCargo,
                'Cargo'  => $item->Cargo,
            ];
        });
    }
    public function saveData($request)
    {
        // Asigna la descripción al modelo
        $this->Cargo = $request->Cargo;

        // Guarda el modelo (esto maneja tanto la creación como la actualización)
        $this->save();

        return $this;
    }
    public function deleteData(){
        return $this->delete();
    }
}
