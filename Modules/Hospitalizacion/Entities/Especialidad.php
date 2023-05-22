<?php

namespace Modules\Hospitalizacion\Entities;

use Illuminate\Database\Eloquent\Model;

class Especialidad extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "Especialidades";
    protected $primaryKey = "IdEspecialidad";
    public $timestamps = false;
    public $incrementing = true;
    protected $fillable = [
        "Nombre",
        "IdDepartamento",
        "TiempoPromedioAtencion",
    ];

    public function servicios()
    {
        return $this->hasMany(Servicio::class);
    }

    public static function getAll()
    {
        return Especialidad::orderBy('Nombre')->get()->transform(function ($item)
        {
            return [
                "IdEspecialidad" => $item->IdTipoServicio,
                "Nombre" => "{$item->Nombre} ({$item->IdEspecialidad})",
            ];
        });
    }
}
