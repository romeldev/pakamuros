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


    public function catalogoServiciosHosp()
    {
        return $this->hasOne(FactCatalogoServiciosHosp::class, 'idPuntoCarga');
    }
}
