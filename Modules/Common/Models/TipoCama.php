<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Cama;

class TipoCama extends ModelSIGH
{
    protected $table = 'SIGH.dbo.TiposCama'; // Asegúrate de que el nombre de la tabla sea correcto

    protected $connection = 'sigh';
    protected $primaryKey = 'IdTipoCama';

    protected $fillable = [
        'IdTipoCama',
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'IdTipoCama' => $item->IdTipoCama,
                'Descripcion'  => $item->Descripcion,
            ];
        });
    }

    public function saveData($request)
    {
        // Asigna la descripción al modelo
        $this->IdTipoCama = $request->IdTipoCama;
        $this->Descripcion = $request->Descripcion;
        // Guarda el modelo (esto maneja tanto la creación como la actualización)
        $this->save();

        return $this;
    }

    public function deleteData()
    {   
        if ($this->camaUsada()->exists()) {
            throw new \Exception("No se puede eliminar: Este tipo de cama está asignada a una cama.");
        }
        return $this->delete();
    }

    public function camaUsada()
    {
        return $this->hasMany(Cama::class, 'IdTiposCama', 'IdTipoCama');
    }
}
