<?php

namespace Modules\Farmacia\Models;

use App\Models\Farmacia\FactCatalogoBienesInsumos;
use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\Traits\HasCompositePrimaryKey;
use Awobaz\Compoships\Compoships;
use Carbon\Carbon;
use Modules\Farmacia\Models\TipoSalidaBienInsumo;

class FarmMovimientoDetalle extends ModelSIGH
{
    use Compoships, HasCompositePrimaryKey;
    protected $table        = "farmMovimientoDetalle";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = ['MovNumero', 'MovTipo', 'idProducto', 'Lote', 'FechaVencimiento', 'IdTipoSalidaBienInsumo'];
    protected $appends        = ['IdProducto', "Codigo"];
    protected $dates        = ["FechaVencimiento"];

    protected $fillable = [
        'MovNumero',
        'MovTipo',
        'idProducto',
        'Lote',
        'FechaVencimiento',
        'IdTipoSalidaBienInsumo',
        'Item',
        'Cantidad',
        'Precio',
        'Total',
        'RegistroSanitario',
        'DocumentoNumero',
        'PrecioLote',
        'PrecioCompraLote',
    ];

    protected $casts = [
        'MovNumero' => 'integer',
        'idProducto' => 'integer',
        'Lote' => 'string',
        'FechaVencimiento' => 'date',
        'IdTipoSalidaBienInsumo' => 'integer',
        'Item' => 'integer',
        'Cantidad' => 'float',
        'Precio' => 'float',
        'Total' => 'float',
        'RegistroSanitario' => 'string',
        'DocumentoNumero' => 'string',
        'PrecioLote' => 'float',
        'PrecioCompraLote' => 'float',
    ];

    public function getIdProductoAttribute()
    {
        return $this->attributes['idProducto'];
    }

    public function getCodigoAttribute()
    {
        return $this->insumo ? $this->insumo->Codigo : null;
    }

    public function movimiento()
    {
        return $this->belongsTo(FarmMovimiento::class, ['MovNumero', 'MovTipo'], ['MovNumero', 'MovTipo']);
    }

    public function insumo()
    {
        return $this->belongsTo(FactCatalogoBienesInsumos::class, 'idProducto', 'IdProducto');
    }

    public function bien()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'idProducto', 'IdProducto');
    }

    public function ventaDetalle()
    {
        return $this->belongsTo(FarmMovimientoVentaDetalle::class, ['MovNumero', 'MovTipo', 'idProducto'], ['MovNumero', 'MovTipo', 'idProducto'])->withDefault();
    }

    public function tipoSalida()
    {
        return $this->belongsTo(TipoSalidaBienInsumo::class, 'IdTipoSalidaBienInsumo', 'idTipoSalidaBienInsumo');
    }

    public function devolucionesLote()
    {
        return $this->hasMany(FacturacionBienesDevoluciones::class, ['MovNumero', 'MovTipo', 'idProducto', 'IdTipoSalidaBienInsumo', 'Lote', 'FechaVencimiento', 'RegistroSanitario'], ['MovNumero', 'MovTipo', 'idProducto', 'IdTipoSalidaBienInsumo', 'Lote', 'FechaVencimiento', 'RegistroSanitario']);
    }

    public function devoluciones()
    {
        return $this->hasMany(FacturacionBienesDevoluciones::class, ['MovNumero', 'MovTipo', 'idProducto'], ['MovNumero', 'MovTipo', 'idProducto']);
    }

    public function saldosLote()
    {
        return $this->hasMany(SaldoDetallado::class, ['idProducto',  'IdTipoSalidaBienInsumo', 'Lote'], ['idProducto',  'IdTipoSalidaBienInsumo', 'Lote']);
    }

    public function saldosLoteView()
    {
        return $this->hasMany(SaldoDetalladoView::class, ['idProducto',  'IdTipoSalidaBienInsumo', 'LoteTrim'], ['idProducto',  'IdTipoSalidaBienInsumo', 'Lote']);
    }

    public function venta()
    {
        return $this->belongsTo(Venta::class, ['MovNumero', 'MovTipo'], ['movNumero', 'movTipo'])->withDefault();
    }

    public function payloadRegistroSanitario()
    {
        return $this->belongsTo(RegistroSanitario::class, 'RegistroSanitario', 'RegistroSanitario')->withDefault();
    }

    public function getLoteAttribute($value)
    {
        return trim($value);
    }

    public function storeVentaDetalle()
    {
        $movVtaDet = new FarmMovimientoVentaDetalle();
        $movVtaDet->MovNumero = $this->MovNumero;
        $movVtaDet->MovTipo = $this->MovTipo;
        $movVtaDet->idProducto = $this->idProducto;
        $movVtaDet->cantidad = $this->Cantidad;
        $movVtaDet->precio = $this->Precio;
        $movVtaDet->total = $this->Total;
        //
        $movVtaDet->RegistroSanitario = $this->RegistroSanitario;
        $movVtaDet->FechaVencimiento = $this->FechaVencimiento;
        $movVtaDet->Lote = $this->Lote;
        $movVtaDet->save();
        return $movVtaDet;
    }

    public static function storeIngreso($data)
    {
        $farmMovDet = new FarmMovimientoDetalle();
        $farmMovDet->MovNumero              = $data['MovNumero'];
        $farmMovDet->MovTipo                = 'E';
        $farmMovDet->idProducto             = $data['IdProducto'];
        $farmMovDet->Lote                   = $data['Lote'];
        $farmMovDet->FechaVencimiento       = $data['FechaVencimiento'];
        $farmMovDet->IdTipoSalidaBienInsumo = $data['IdTipoSalidaBienInsumo'];
        $farmMovDet->Cantidad               = $data['Cantidad'];
        $farmMovDet->Precio                 = $data['Precio'];
        $farmMovDet->PrecioLote             = $data['Precio'];
        $farmMovDet->PrecioCompraLote       = $data['PrecioCompraLote'] ?? null;
        $farmMovDet->Total                  = $data['Precio'] * $data['Cantidad'];
        $farmMovDet->RegistroSanitario      = $data['RegistroSanitario'];
        $farmMovDet->DocumentoNumero        = needle($data)->DocumentoNumero;
        $farmMovDet->Item                   = $data['Item'];
        $farmMovDet->save();
        $fechaVencimiento = Carbon::parse($data['FechaVencimiento']);
        Saldo::actualizaSaldosPorProducto(
            'E',
            $data['IdAlmanceDestino'],
            $data['IdProducto'],
            $data['Lote'],
            $fechaVencimiento->format('d-m-Y'),
            $data['Cantidad'],
            $data['Precio'],
            $data['IdTipoSalidaBienInsumo'],
            $farmMovDet->RegistroSanitario
        );
        Saldo::actualizaSaldosMensual(
            'E',
            $data['IdAlmanceDestino'],
            $data['IdProducto'],
            $data['Cantidad'],
            $data['FechaMovimiento'],
            $data['Lote'],
            $fechaVencimiento->format('d-m-Y'),
            $data['Precio'],
            $data['IdTipoSalidaBienInsumo']
        );
        return $farmMovDet;
    }
}
