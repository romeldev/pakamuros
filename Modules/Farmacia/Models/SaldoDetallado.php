<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\Models\Parametros;
use Awobaz\Compoships\Compoships;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Models\DetalleInventario;
use Modules\Farmacia\Models\RegistroSanitarioView;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\Traits\HasCompositePrimaryKey;

class SaldoDetallado extends ModelSIGH
{
    use Compoships, HasCompositePrimaryKey;
    protected $table        = "farmSaldoDetallado";
    protected $primaryKey   = ['idAlmacen', 'idProducto', 'Lote', 'FechaVencimiento', 'IdTipoSalidaBienInsumo'];
    protected $appends        = ['IdProducto'];
    public    $incrementing = false;

    protected $fillable     = [
        "idAlmacen",
        "idProducto",
        "Lote",
        "FechaVencimiento",
        "IdTipoSalidaBienInsumo",
        "Cantidad",
        "Precio",
        "RegistroSanitario",
    ];

    protected $casts = [
        "IdTipoSalidaBienInsumo" => "integer",
        "idProducto" => "integer",
        "idAlmacen" => "integer",
        "Cantidad" => "float",
        "Precio" => "float",
        "FechaVencimiento" => "date:Y-m-d",
    ];

    public function getIdProductoAttribute()
    {
        return $this->attributes['idProducto'];
    }

    public function scopeWhereLote($query, $lote)
    {
        return $query->where(DB::raw("RTRIM(Lote)"), trim($lote));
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

    public function scopeWhereHasSaldoCab($query)
    {
        return $query->whereHas('SaldoCab', function ($query) {
            $query->where('Cantidad', '>', 0);
        });
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('FechaVencimiento', 'asc');
    }

    /**
     * DevuelveDetalleProductosConLotes
     * @param  int  $idsProducto
     * @param  int  $idAlmacen
     * @param  bool $param347 acepta saldos de VENTAS en opción INTERV.SANITARIAS para tipoSismed='Soporte','Estrategicos'
     * @param  int  $idTipoSalida (1 => Venta, 2 => Estrategico, 3 => Venta y Estrategico, 4 => donaciones)
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function scopeWhereFarmPuedeDispensar($query, int $idAlmacen, int $idsProducto, bool $param347, ?int $idTipoSalida = null)
    {
        return $query->whereProducto($idsProducto)->whereAlmacen($idAlmacen)
            ->whereHasSaldo()
            ->whereHasSaldoCab()
            ->when($param347, function ($query) use ($idTipoSalida) {
                return $query->where("IdTipoSalidaBienInsumo", $idTipoSalida);
            });
    }

    public function scopeWhereFarmPuedeDispensarLote($query, int $idAlmacen, int $idProducto, string $lote, string $fVencimiento, bool $param347, ?int $idTipoSalida = null)
    {
        return $query->whereProducto($idProducto)
            ->whereAlmacen($idAlmacen)
            ->WhereLote($lote)
            // ->whereHasSaldo()
            ->whereHasSaldoCab()
            ->whereDate('FechaVencimiento', $fVencimiento)
            ->when($param347, function ($query) use ($idTipoSalida) {
                return $query->where("IdTipoSalidaBienInsumo", $idTipoSalida);
            });
    }

    public function scopeWhereFarmPuedeDispensarVarios($query, int $idAlmacen, array $idsProducto, ?int $idTipoSalida = null)
    {
        $param347 = Parametros::where('IdParametro', 347)->first();
        return $query->whereProductoIn($idsProducto)->whereAlmacen($idAlmacen)
            // ->whereHasSaldo()
            ->whereHasSaldoCab()
            ->when($param347->ValorTexto !== 'S', function ($query) use ($idTipoSalida) {
                return $query->where("IdTipoSalidaBienInsumo", $idTipoSalida);
            });
    }

    public function scopeWhereIsInputLote($query, int $idAlmacen, int $idProducto, string $lote, string $fVencimiento, int $idTipoSalida)
    {
        return $query->whereProducto($idProducto)
            ->whereAlmacen($idAlmacen)
            ->WhereLote($lote)
            ->whereDate('FechaVencimiento', $fVencimiento)
            ->where("IdTipoSalidaBienInsumo", $idTipoSalida);
    }

    // public function scopeWhereIsInput($query, int $idAlmacen, array $idsProducto, ?int $idTipoSalida)
    // {
    //     return $query->whereProductoIn($idsProducto)->whereAlmacen($idAlmacen)
    //         ->when($idTipoSalida, function ($query) use ($idTipoSalida) {
    //             return $query->where("IdTipoSalidaBienInsumo", $idTipoSalida);
    //         });
    // }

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

    public function registroSanitarioView()
    {
        return $this->hasOne(RegistroSanitarioView::class, ['IdProducto', 'Lote', 'IdTipoSalidaBienInsumo'], ['idProducto', 'Lote', 'IdTipoSalidaBienInsumo'])->withDefault();
    }

    public function saldoCab()
    {
        return $this->belongsTo(Saldo::class, ['idProducto', 'idAlmacen', 'IdTipoSalidaBienInsumo'], ['idProducto', 'idAlmacen', 'IdTipoSalidaBienInsumo']);
    }

    public function inventarioDetalle()
    {
        return $this->belongsTo(DetalleInventario::class, "FechaVencimiento", "FechaVencimiento");
    }

    public function almacen(){
        return $this->belongsTo(Almacen::class, 'idAlmacen', 'idAlmacen');
    }

}
