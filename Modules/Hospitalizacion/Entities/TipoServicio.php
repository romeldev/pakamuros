<?php

namespace Modules\Hospitalizacion\Entities;

use Illuminate\Database\Eloquent\Model;

class TipoServicio extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "TiposServicio";
    protected $primaryKey = "IdTipoServicio";
    public $timestamps = false;
    public $incrementing = true;
    protected $fillable = [
        "Descripcion",
        "Abreviatura",
        "Color",
    ];

    public function servicios()
    {
        return $this->hasMany(Servicio::class, 'IdTipoServicio', 'IdTipoServicio');
    }

    public static function getServiciosOrderByEspecialidad(int $IdTipoServicio)
    {
        return Servicio::join('Especialidades', 'Especialidades.IdEspecialidad', 'Servicios.IdEspecialidad')
            ->where('Servicios.IdTipoServicio', $IdTipoServicio)
            ->orderBy('Especialidades.Nombre')
            ->get(['Servicios.*', 'Especialidades.Nombre as NombreEspecialidad']);
    }

    public static function getAll()
    {
        return TipoServicio::orderBy('Descripcion')->get()->transform(function ($item)
        {
            return [
                "IdTipoServicio" => $item->IdTipoServicio,
                "Descripcion" => "{$item->Descripcion} ({$item->IdTipoServicio})",
            ];
        });
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoServicio,
                'text'  => $item->Descripcion
            ];
        });
    }
}
