<?php

namespace App\Models\Configuracion;

use Illuminate\Database\Eloquent\Model;

class SubclasificacionDiagnostico extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "SubclasificacionDiagnosticos";
    public $incrementing    = true;
    public $timestamps      = false;
    protected $primaryKey   = "IdSubclasificacionDx";

    public function scopeWhereClasificacionIn($query, $clasificaciones)
    {
        return $query->whereIn('IdClasificacionDx', $clasificaciones);
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Descripcion')->get()->transform(function ($item) {
            return [
                'value' => $item->IdSubclasificacionDx,
                'text'  => $item->Descripcion
            ];
        });
    }
}
