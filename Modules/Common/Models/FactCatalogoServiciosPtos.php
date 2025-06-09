<?php

namespace Modules\Common\Models;

use App\Imports\Mantenimiento\CatalogoServicios;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use Illuminate\Database\Eloquent\Model;

class FactCatalogoServiciosPtos extends Model
{
    protected $table = 'SIGH.dbo.FactCatalogoServiciosPtos';

    protected $fillable = [

        'idPuntoCarga',
        'idProducto',

    ];

    public function catalogoServicios()
    {
        return $this->hasOne(CatalogoServicio::class, 'IdProducto');
    }
    public function catalogoServiciosNuevo()
    {
        return $this->hasOne(CatalogoServicio::class, 'IdProducto', 'idProducto');
    }


    public function catalogoServiciosHosp()
    {
        return $this->hasOne(FactCatalogoServiciosHosp::class, 'idPuntoCarga');
    }
    public function scopeDisplaySelect($builder)
    {
        return $builder->with('catalogoServiciosNuevo') // Cargar la relación
            ->where('idPuntoCarga', 3) // Filtrar por idPuntoCarga = 3
            ->get()
            ->transform(function ($item) {
                // Verificar si catalogoServiciosNuevo existe y tiene Codigo y Nombre
                $codigo = $item->catalogoServiciosNuevo->Codigo ?? '';
                $nombre = $item->catalogoServiciosNuevo->Nombre ?? 'Sin nombre';
    
                // Concatenar Codigo y Nombre
                $text = '[' . $codigo . ']' . ' - ' . $nombre;
    
                return [
                    'value' => $item->idProducto,
                    'text'  => $text, // Usar el texto concatenado
                ];
            });
    }
}
