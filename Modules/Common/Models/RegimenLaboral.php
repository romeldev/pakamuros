<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class RegimenLaboral extends ModelSIGH
{
    protected $table = 'SIGH.dbo.RegimenLaboral'; // Asegúrate de que el nombre de la tabla sea correcto

    protected $primaryKey = 'IdRegimenLaboral';

    protected $fillable = ['Descripcion', 'Codigo', 'Estado'];

    protected $casts = [
        'Estado' => 'boolean',
    ];

    public $timestamps = false; // Si no estás usando timestamps

    public function scopeDisplaySelect($builder)
    {
        return $builder->where('Estado', true)->get()->transform(function ($item) {
            return [
                'value' => $item->IdRegimenLaboral,
                'text'  => $item->Descripcion
            ];
        });
    }
    public function setCodigoAttribute($value)
    {
        $this->attributes['Codigo'] = strtoupper($value);
    }
    public function saveData($request)
    {
        // Asigna la descripción al modelo
        $this->Descripcion = $request->Descripcion;
        $this->Codigo = $request->Codigo;
        $this->Estado = $request->Estado;

        // Guarda el modelo (esto maneja tanto la creación como la actualización)
        $this->save();

        return $this;
    }

    public function deleteData()
    {
        $this->delete();
        return true;
    }

    public function regimenEmpleados()
    {
        return $this->hasMany(Empleado::class, 'IdRegimenLaboral', 'IdRegimenLaboral');
    }

    public function condicionLaboral()
    {
        return $this->hasMany(CondicionTrabajo::class, 'IdRegimenLaboral', 'IdRegimenLaboral');
    }

}
