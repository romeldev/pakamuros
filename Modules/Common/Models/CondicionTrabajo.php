<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class CondicionTrabajo extends ModelSIGH
{
    protected $table = 'SIGH.dbo.TiposCondicionTrabajo'; // Asegúrate de que el nombre de la tabla sea correcto

    protected $primaryKey = 'IdCondicionTrabajo';

    protected $fillable = ['Descripcion', 'Estado', 'IdRegimenLaboral'];

    protected $casts = [
        'Estado' => 'boolean',
        'IdRegimenLaboral' => 'integer'
    ];

    public $timestamps = false; // Si no estás usando timestamps

    public function scopeDisplaySelect($builder)
    {
        return $builder->where('Estado', true)->get()->transform(function ($item) {
            return [
                'value' => $item->IdCondicionTrabajo,
                'text'  => $item->Descripcion
            ];
        });
    }
    public function saveData($request)
    {
        // Asigna la descripción al modelo
        $this->Descripcion = $request->Descripcion;
        $this->IdRegimenLaboral = $request->IdRegimenLaboral;
        $this->Estado = $request->Estado;

        // Guarda el modelo (esto maneja tanto la creación como la actualización)
        $this->save();

        return $this;
    }

    // public function deleteData(){
    //     return $this->forceDelete();
    // }

    public function tipoRegimen()
    {                                                   //actual            pk de la otra tabla
        return $this->belongsTo(RegimenLaboral::class, 'IdRegimenLaboral', 'IdRegimen');
    }

}
