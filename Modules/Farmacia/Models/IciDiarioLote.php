<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Awobaz\Compoships\Compoships;

class IciDiarioLote extends ModelBase
{
    use Compoships;
    protected $table = 'HGJ_ICI_DIARIO_LOTE';

    protected $attributes = [
        'CodigoEje',
        'CodigoPre',
        'TipoSum',
        'Periodo',
        'CodigoMed',
        'RegistroSanitario',
        'Lote',
        'FecExp',
        'PrecioAdquisicion',
        'PrecioOperacion',
        'SaldoPrevio',
        'Saldo',
        'Ingreso',
        'Reingreso',
        'Venta',
        'DevPart',
        'Sis',
        'DevSis',
        'InterSanitaria',
        'FacPerdida',
        'DefNacional',
        'Exoneraciones',
        'Soat',
        'DevSoat',
        'CredHosp',
        'DevCredHosp',
        'OtroConvenio',
        'DevOtroConvenio',
        'DevStock',
        'Vencido',
        'Merma',
        'Distribucion',
        'Transferencia',
        'VentaInst',
        'DevVencido',
        'DevMerma',
        'OtrasSalidas',
        'DevPacTotal',
        'TotalSalidas',
        'StockFin',
        'DoFecExp',
        'Requerimiento',
        'DoSaldoPrevio',
        'DoSaldo',
        'DoIngreso',
        'DoSalida',
        'DoOtraSalida',
        'DoTotalSalida',
        'DoStockFin',
        'FechaReporte',
        'FechaGenerado',
        'IdProducto',
        'IdAlmacen',
        'Corregido',
    ];

    protected $casts = [
        'PrecioAdquisicion' => 'double',
        'PrecioOperacion'   => 'double',
        'FecExp' => 'date',
    ];

    public function getProductoAttribute()
    {
        return $this->item->Nombre;
    }

    public function item()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'IdProducto');
    }

    public function almacen()
    {
        return $this->belongsTo(Almacen::class, 'IdAlmacen', 'idAlmacen')->withDefault();
    }

    // public function movements()
    // {
    //     return $this->hasMany(FarmMovimientoDetalle::class, ['idProducto', 'Lote'], ['IdProducto', 'Lote']);
    // }
}
