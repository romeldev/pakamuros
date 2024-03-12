<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\Models\Parametros;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Awobaz\Compoships\Compoships;

class SaldoDetallado extends ModelSIGH
{
    use Compoships;
    protected $table        = "farmSaldoDetallado";
    protected $primaryKey   = null;
    public    $incrementing = false;

    protected $fillable     = [
        "idAlmacen",
        "idProducto",
        "Lote",
        "FechaVencimiento",
        "IdTipoSalidaBienInsumo",
        "Cantidad",
        "Precio",
    ];

    protected $casts = [
        "IdTipoSalidaBienInsumo" => "integer",
        "idProducto" => "integer",
        "idAlmacen" => "integer",
        "Cantidad" => "float:2",
        "Precio" => "float:2",
        "FechaVencimiento" => "date:Y-m-d",
    ];

    public function scopeWhereLote($query, $lote)
    {
        return $query->where("Lote", $lote);
    }

    public function scopeWhereProductoIn($query, array $idsProducto)
    {
        return $query->whereIn("idProducto", $idsProducto);
    }

    public function scopeWhereProducto($query, int $idProducto)
    {
        return $query->where("idProducto", $idProducto);
    }

    public function scopeWhereAlmacen($query, $idAlmacen)
    {
        return $query->where("idAlmacen", $idAlmacen);
    }

    public function scopeWhereHasSaldo($query)
    {
        return $query->where("Cantidad", ">", 0);
    }

    /**
     * DevuelveDetalleProductosConLotes
     * @param  array  $idsProducto
     * @param  int  $idAlmacen
     * @param  int  $idTipoSalida (1 => Venta, 2 => Estrategico, 3 => Venta y Estrategico, 4 => donaciones)
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function scopeWhereFarmPuedeDispensar($query, array $idsProducto, int $idAlmacen, ?int $idTipoSalida = null)
    {
        $param347 = Parametros::where('IdParametro', 347)->first();
        return $query->whereProductoIn($idsProducto)->whereAlmacen($idAlmacen)
            ->whereHasSaldo()
            ->when($param347->ValorTexto !== 'S', function ($query) use ($idTipoSalida) {
                return $query->where("IdTipoSalidaBienInsumo", $idTipoSalida);
            });
    }

    public function scopeWhereIsInput($query, array $idsProducto, int $idAlmacen, ?int $idTipoSalida)
    {
        return $query->whereProductoIn($idsProducto)->whereAlmacen($idAlmacen)
            ->when($idTipoSalida, function ($query) use ($idTipoSalida) {
                return $query->where("IdTipoSalidaBienInsumo", $idTipoSalida);
            });
    }

    public function getLoteAttribute($value)
    {
        return trim($value);
    }

    public function tipoSalida()
    {
        return $this->belongsTo(TipoSalidaBienInsumo::class, "IdTipoSalidaBienInsumo", "idTipoSalidaBienInsumo");
    }

    public function producto()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, "idProducto", "IdProducto");
    }

    public function registroSanitario()
    {
        return $this->hasOne(RegistroSanitarioView::class, ['IdProducto', 'Lote', 'IdTipoSalidaBienInsumo'], ['IdProducto', 'Lote', 'IdTipoSalidaBienInsumo'])->withDefault();
    }

    public function saldoNsfarm()
    {
        return $this->belongsTo(Saldo::class, ['idProducto', 'idAlmacen', 'IdTipoSalidaBienInsumo'], ['idProducto', 'idAlmacen', 'IdTipoSalidaBienInsumo']);
    }
}
