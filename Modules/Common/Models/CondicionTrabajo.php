<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use Modules\His\Models\HisCondicion;

class CondicionTrabajo extends ModelSIGH
{
    protected $table = 'SIGH.dbo.TiposCondicionTrabajo'; // Asegúrate de que el nombre de la tabla sea correcto

    protected $primaryKey = 'IdCondicionTrabajo';

    protected $fillable = ['Descripcion', 'Estado', 'IdRegimenLaboral', 'IdCondicionHis'];

    protected $casts = [
        'Estado' => 'boolean',
        'IdRegimenLaboral' => 'integer',
        'IdCondicionHis' => 'integer',
    ];

    public $timestamps = false; // Si no estás usando timestamps

    public function scopeDisplaySelect($builder, $idRegimenLaboral = null)
    {
        if ($idRegimenLaboral) {
            $builder->where('IdRegimenLaboral', $idRegimenLaboral)
                    ->where('Estado', true);
        }

        return $builder->where('Estado', true)->get()->transform(function ($item) {
            return [
                'value' => $item->IdCondicionTrabajo,
                'text'  => $item->Descripcion,
                'IdRegimenLaboral' => $item->IdRegimenLaboral,
            ];
        });
    }

    public function saveData($request)
    {
        // Asigna la descripción al modelo
        $this->Descripcion = $request->Descripcion;
        $this->IdRegimenLaboral = $request->IdRegimenLaboral;
        $this->Estado = $request->Estado;
        $this->IdCondicionHis = $request->IdCondicionHis;

        // Guarda el modelo (esto maneja tanto la creación como la actualización)
        $this->save();

        return $this;
    }

    // public function deleteData(){
    //     return $this->forceDelete();
    // }

    public function tipoRegimen()
    {                                                   //actual            pk de la otra tabla si se está usando
        return $this->belongsTo(RegimenLaboral::class, 'IdRegimenLaboral', 'IdRegimenLaboral');
    }

    public function empleados()
    {
        return $this->hasMany(Empleado::class, 'IdCondicionTrabajo', 'IdCondicionTrabajo');  // Relación inversa
    }

    public function condicionHis(){
        return $this->belongsTo(HisCondicion::class, 'IdCondicionHis', 'IdCondicion');
    }


}
