<?php

namespace App\Models\Mantenimiento;

use App\Models\Configuracion\FactCatalogoServicios;
use App\Models\Farmacia\FactCatalogoBienesInsumos;
use App\SIGH\Models\Common\FactCatalogoServiciosHosp;
use App\SIGH\Models\Facturacion\CatalogoBienInsumoHosp;
use App\SIGH\Models\Facturacion\PuntoCarga;
use Illuminate\Database\Eloquent\Model;

class FactCatalogoServiciosPtos extends Model
{
    public $timestamps = false;
    protected $table = 'FactCatalogoServiciosPtos';
    protected $primaryKey = null;
    public $incrementing = false;
    protected $connection = 'sqlsrv_sigh';

    protected $fillable = [
        'idPuntoCarga',
        'idProducto',
        'EsPreVenta'
    ];

    public function puntoCarga()
    {
        return $this->belongsTo(PuntoCarga::class, 'idPuntoCarga', 'IdPuntoCarga');
    }

        // Relación con FactCatalogoServicios
    public function productoServicios()
    {
        return $this->belongsTo(FactCatalogoServicios::class, 'idProducto');
    }

    // Relación con FactCatalogoServiciosHosp
    public function serviciosHosp()
    {
        return $this->belongsTo(FactCatalogoServiciosHosp::class, 'idProducto', 'IdProducto');
    }

}
