<?php

namespace Modules\Common\Models;

use App\Models\Mantenimiento\FactCatalogoServiciosPtos;
use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoServicio;

// Tabla 2. Deatlle de cada paquete
class FacturacionCatalogoPaquetes extends ModelSIGH
{
    protected $table = 'SIGH.dbo.FacturacionCatalogoPaquetes';

    protected $fillable = [
        'idFactPaquete',
        'idProducto',
        'idPuntoCarga',
        'Cantidad',
        'Precio',
        'Importe'
    ];

    public function catalogoPaquete()
    {
        return $this->belongsTo(FactCatalogoPaquete::class, 'idFactPaquete', 'idFactPaquete');
    }

    public function catalogoBienesInsumos()
    {
        return $this->hasMany(CatalogoBienInsumo::class, 'IdProducto', 'IdProducto');
    }

    public function catalogoBienesInsumosHosp()
    {
        return $this->belongsTo(FactCatalogoBienesInsumosHosp::class, 'idProducto', 'IdProducto');
    }

    public function catalogoServiciosHosp()
    {
        return $this->belongsTo(FactCatalogoServiciosHosp::class, 'idProducto', 'IdProducto');
    }

    //ACCEDE A LOS NOMBRE DE LOS PRODCUTOS
    public function catalogoBienInsumo()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'idProducto', 'IdProducto');
    }
    public function catalogoServicio()
    {
        return $this->belongsTo(CatalogoServicio::class, 'idProducto', 'IdProducto');
    }

}
