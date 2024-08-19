<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Awobaz\Compoships\Compoships;
use Illuminate\Support\Facades\DB;

class Saldo extends ModelSIGH
{

    use Compoships;
    protected $table = 'farmSaldo';
    protected $primaryKey = null;
    public $incrementing = false;

    protected $fillable = [
        'idAlmacen',    // pk
        'idProducto',   // pk
        'IdTipoSalidaBienInsumo',
        'cantidad',
        'Precio',
    ];

    protected $casts = [
        'idAlmacen' => 'integer',
        'idProducto' => 'integer',
        'IdTipoSalidaBienInsumo' => 'integer',
    ];

    public function almacen()
    {
        return $this->belongsTo(Almacen::class, 'idAlmacen', 'idAlmacen');
    }

    public function detallado()
    {
        return $this->hasMany(SaldoDetallado::class, ['idAlmacen', 'idProducto'], ['idAlmacen', 'idProducto']);
    }

    public function producto()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'idProducto', 'IdProducto');
    }

    /**
     * @param $fechaVencimiento d-m-Y
     */
    public static function actualizaSaldosPorProductoDeprecated($entradaSalida, $idAlmacen, $idProducto, $lote, $fechaVencimiento, int $cantidad, $precio, int $idTipoSalidaBienInsumo)
    {
        $upd_data = [
            $entradaSalida,
            $idAlmacen,
            $idProducto,
            $lote,
            $fechaVencimiento,
            $cantidad,
            $precio,
            $idTipoSalidaBienInsumo,
        ];

        //dd($fechaVencimiento, $idProducto, $idAlmacen);

        return DB::connection("sigh")->statement("EXEC FarmActualizaSaldosPorProducto ?,?,?,?,?,?,?,?", $upd_data);
    }

    public static function actualizaSaldosPorProducto($entradaSalida, $idAlmacen, $idProducto, $lote, $fechaVencimiento, int $cantidad, $precio, int $idTipoSalidaBienInsumo, $registroSanitario)
    {
        $params = [
            $entradaSalida,
            $idAlmacen,
            $idProducto,
            $lote,
            $fechaVencimiento,
            $cantidad,
            $precio,
            $idTipoSalidaBienInsumo,
            $registroSanitario
        ];

        return DB::connection("sigh")->statement("EXEC FarmHGJActualizaSaldosPorProducto ?,?,?,?,?,?,?,?,?", $params);
    }

    public static function actualizaSaldosMensual($entradaSalida, $idAlmacen, $idProducto, int $cantidad, $fechaMov, $lote, $fechaVencimiento, $precio, int $idTipoSalidaBienInsumo)
    {
        $upd_data = [
            $entradaSalida,
            $idAlmacen,
            $idProducto,
            $cantidad,
            $fechaMov,
            $lote,
            $fechaVencimiento,
            $precio,
            $idTipoSalidaBienInsumo,
        ];

        return DB::connection("sigh")->statement("EXEC FarmActualizaSaldosMensual  ?,?,?,?,?,?,?,?,?", $upd_data);
    }
}
