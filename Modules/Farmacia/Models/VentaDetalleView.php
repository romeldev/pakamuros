<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use Awobaz\Compoships\Compoships;
use Modules\Facturacion\Models\FacturacionBienFinanciamiento;
use Modules\Facturacion\Models\FuenteFinanciamiento;
use Modules\Facturacion\Models\TipoFinanciamiento;

class VentaDetalleView extends ModelSIGH
{
    use Compoships;
    protected $table        = "FarmVentaDetalleView";
    public $incrementing    = false;
    protected $primaryKey   = null;

    protected $fillable = [
        'MovNumero',
        'MovTipo',
        'Item',
        'Lote',
        'FechaVencimiento',
        'Cantidad',
        'Precio',
        'Total',
        'RegistroSanitario',
        'DocumentoNumero',
        'idProducto',
        'IdTipoSalidaBienInsumo',
        'Codigo',
        'Nombre',
        'idOrden',
        'idEstadoMovimiento',
        'idAlmacenOrigen',
        'idAlmacenDestino',
        'idCuentaAtencion',
        'idComprobantePago',
        'idReceta',
        'idPreventa',
        'idPaciente',
        'idPrescriptor',
        'idTipoReceta',
        'idDiagnostico',
        'IdServicioPaciente',
        'idFuenteFinanciamiento',
        'idTipoFinanciamiento',
        'fechaCreacion',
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
        'idOrden' => 'integer',
        'idEstadoMovimiento' => 'integer',
        'idAlmacenOrigen' => 'integer',
        'idAlmacenDestino' => 'integer',
        'idCuentaAtencion' => 'integer',
        'idComprobantePago' => 'integer',
        'fechaCreacion' => 'datetime',
        'idReceta' => 'integer',
        'idPreventa' => 'integer',
        'idPaciente' => 'integer',
        'idPrescriptor' => 'integer',
        'idTipoReceta' => 'integer',
        'idDiagnostico' => 'integer',
        'IdServicioPaciente' => 'integer',
        'idFuenteFinanciamiento' => 'integer',
        'idTipoFinanciamiento' => 'integer',
    ];



    public function origen()
    {
        return $this->belongsTo(Almacen::class, 'idAlmacenOrigen', 'idAlmacen');
    }

    public function destino()
    {
        return $this->belongsTo(Almacen::class, 'idAlmacenDestino', 'idAlmacen');
    }

    public function tipoSalida()
    {
        return $this->belongsTo(TipoSalidaBienInsumo::class, 'IdTipoSalidaBienInsumo', 'idTipoSalidaBienInsumo');
    }

    public function saldos()
    {
        return $this->hasMany(Saldo::class, 'idProducto', 'idProducto');
    }
    public function saldosDetallados()
    {
        return $this->hasMany(SaldoDetallado::class, 'idProducto', 'idProducto');
    }

    public function saldosLote()
    {
        return $this->hasMany(SaldoDetallado::class, ['idProducto',  'IdTipoSalidaBienInsumo', 'Lote'], ['idProducto',  'IdTipoSalidaBienInsumo', 'Lote']);
    }

    public function saldosLoteView()
    {
        return $this->hasMany(SaldoDetalladoView::class, ['idProducto',  'IdTipoSalidaBienInsumo', 'LoteTrim'], ['idProducto',  'IdTipoSalidaBienInsumo', 'Lote']);
    }

    public function getLoteAttribute($value)
    {
        return trim($value);
    }

    public function devoluciones()
    {
        return $this->hasMany(FacturacionBienesDevoluciones::class, ['MovNumero', 'MovTipo', 'idProducto'], ['MovNumero', 'MovTipo', 'idProducto']);
    }

    public function bienesFinanciados()
    {
        return $this->hasMany(FacturacionBienFinanciamiento::class, ['MovNumero', 'MovTipo', 'IdProducto'], ['MovNumero', 'MovTipo', 'idProducto']);
    }

    public function fuenteFinanciamiento()
    {
        return $this->belongsTo(FuenteFinanciamiento::class, 'idFuenteFinanciamiento', 'IdFuenteFinanciamiento')->withDefault();
    }

    public function tipoFinanciamiento()
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'idTipoFinanciamiento', 'IdTipoFinanciamiento')->withDefault();
    }

}
