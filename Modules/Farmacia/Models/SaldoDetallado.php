<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;

class SaldoDetallado extends ModelSIGH
{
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

    public function scopeWhereProductoIn($query,array $idsProducto)
    {
        return $query->whereIn("idProducto", $idsProducto);
    }

    public function scopeWhereProducto($query,int $idProducto)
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
}
