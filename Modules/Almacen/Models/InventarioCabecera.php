<?php

namespace Modules\Almacen\Models;

use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Model;
use Modules\Almacen\Models\SIGA\CatalogoBienServicio;
use App\Traits\HasCompositePrimaryKey;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventarioCabecera extends Model
{
    use HasCompositePrimaryKey, Compoships;
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = true;
    protected $table        = 'alm_inventario_cabecera';
    protected $primaryKey   = ['inventario_id', 'TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN'];
    protected $appends      = ['show_btns'];

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'inventario_id',
        'TIPO_BIEN',
        'GRUPO_BIEN',
        'CLASE_BIEN',
        'FAMILIA_BIEN',
        'ITEM_BIEN',
        'cantidad',
        'precio',
        'total',
        'cantidad_saldo',
        'cantidad_faltante',
        'cantidad_sobrante',
    ];

    protected $casts = [
        'inventario_id'     => 'integer',
        'precio'            => 'float',
        'total'             => 'float',
    ];

    public function getShowBtnsAttribute()
    {
        $btns = (object)['edit' => false];
        if (Auth::check()) {
            $inventario_ids = DB::table('alm_almacen_responsable AS alm_res')
                ->join('alm_inventarios AS inv', 'alm_res.almacen_id', 'inv.almacen_id')
                ->where('alm_res.empleado_id', '=', Auth::user()->IdEmpleado)->pluck('inv.id');
            $btns->edit = in_array($this->inventario_id, $inventario_ids->toArray()) || Auth::user()->is_admin;
        }
        return $btns;
    }

    public function scopeByUserAuth($builder)
    {
        $inventario_ids = DB::table('alm_almacen_responsable AS alm_res')
            ->join('alm_inventarios AS inv', 'alm_res.almacen_id', 'inv.almacen_id')
            ->where('alm_res.empleado_id', '=', Auth::user()->IdEmpleado)->pluck('inv.id');
        $builder->whereIn('inventario_id', $inventario_ids);
    }

    public function scopeWhereByItemName($builder, $item_name)
    {
        $keys_concat = CatalogoBienServicio::selectRaw("CONCAT(TIPO_BIEN,'-',GRUPO_BIEN,'-',CLASE_BIEN,'-',FAMILIA_BIEN,'-',ITEM_BIEN) AS keys")->where('NOMBRE_ITEM', 'like', "%$item_name%")->pluck('keys');
        $builder->whereIn(DB::raw("CONCAT(TIPO_BIEN,'-',GRUPO_BIEN,'-',CLASE_BIEN,'-',FAMILIA_BIEN,'-',ITEM_BIEN)"), $keys_concat->toArray());

        /*whereHas('bien', function ($q) use ($item_name) {
            $q->where('NOMBRE_ITEM', 'like', "%$item_name%");
        });*/
    }

    /**
     * UPDATE INVENTARIOCABECERA WITH NEW DETAIL
     *
     * @param InventarioDetalle $invDetalle
     * @return InventarioCabecera
     */
    public static function InventarioDetailAdded(InventarioDetalle $invDetalle)
    {
        $invCabQuery = InventarioCabecera::where([
            ['inventario_id', '=', $invDetalle->inventario_id],
            ['TIPO_BIEN', '=', $invDetalle->TIPO_BIEN],
            ['GRUPO_BIEN', '=', $invDetalle->GRUPO_BIEN],
            ['CLASE_BIEN', '=', $invDetalle->CLASE_BIEN],
            ['FAMILIA_BIEN', '=', $invDetalle->FAMILIA_BIEN],
            ['ITEM_BIEN', '=', $invDetalle->ITEM_BIEN]
        ]);
        $invCab = null;
        if (! $invCabQuery->first()) {
            $invCab = new InventarioCabecera;
            $invCab->inventario_id      = $invDetalle->inventario_id;
            $invCab->TIPO_BIEN          = $invDetalle->TIPO_BIEN;
            $invCab->GRUPO_BIEN         = $invDetalle->GRUPO_BIEN;
            $invCab->CLASE_BIEN         = $invDetalle->CLASE_BIEN;
            $invCab->FAMILIA_BIEN       = $invDetalle->FAMILIA_BIEN;
            $invCab->ITEM_BIEN          = $invDetalle->ITEM_BIEN;
            $invCab->cantidad           = $invDetalle->cantidad;
            $invCab->precio             = $invDetalle->precio;
            $invCab->total              = ($invCab->cantidad) * ($invDetalle->precio);
            $invCab->cantidad_saldo     = $invDetalle->cantidad;
            $invCab->save();
        } else {
            $invCab = $invCabQuery->lockForUpdate()->first();
            $invCab->cantidad           +=  $invDetalle->cantidad;
            $invCab->precio             = $invDetalle->precio;
            $invCab->total              = ($invCab->cantidad) * ($invDetalle->precio);
            $invCab->cantidad_saldo     +=  $invDetalle->cantidad;
            $invCab->save();
        }
        return $invCab;
    }
    /**
     * UPDATE INVENTARIOCABECERA WITH REMOVED DETAIL
     *
     * @param InventarioDetalle $invDetalle
     * @return InventarioCabecera
     */
    public static function InventarioDetailRemoved(InventarioDetalle $invDetalle)
    {
        $invCab = InventarioCabecera::firstWhere([
            ['inventario_id', '=', $invDetalle->inventario_id],
            ['TIPO_BIEN', '=', $invDetalle->TIPO_BIEN],
            ['GRUPO_BIEN', '=', $invDetalle->GRUPO_BIEN],
            ['CLASE_BIEN', '=', $invDetalle->CLASE_BIEN],
            ['FAMILIA_BIEN', '=', $invDetalle->FAMILIA_BIEN],
            ['ITEM_BIEN', '=', $invDetalle->ITEM_BIEN]
        ]);

        $invDetalleTemp = clone $invDetalle;
        if ($invCab->detalles->count() > 1) {
            $invDetalle->delete();
            $lastInvDetalle = $invCab->last_detalle;
            //UPDATE CABECERA
            $invCab->cantidad           = $invCab->cantidad - $invDetalleTemp->cantidad;
            $invCab->precio             = $lastInvDetalle->precio;
            $invCab->total              = ($invCab->cantidad) * ($lastInvDetalle->precio);
            $invCab->cantidad_saldo     = $invCab->cantidad_saldo + $invDetalleTemp->cantidad;
            $invCab->save();
        } else {
            $invDetalle->delete();
            $invCab->delete();
        }
        return $invCab;
    }
    /**
     * Nullify INVENTARIOCABECERA WITH REMOVED DETAIL
     *
     * @param InventarioDetalle $invDetalle
     * @return InventarioCabecera
     */
    public static function InventarioDetailNullify(InventarioDetalle $invDetalle)
    {
        $invCab = InventarioCabecera::firstWhere([
            ['inventario_id', '=', $invDetalle->inventario_id],
            ['TIPO_BIEN', '=', $invDetalle->TIPO_BIEN],
            ['GRUPO_BIEN', '=', $invDetalle->GRUPO_BIEN],
            ['CLASE_BIEN', '=', $invDetalle->CLASE_BIEN],
            ['FAMILIA_BIEN', '=', $invDetalle->FAMILIA_BIEN],
            ['ITEM_BIEN', '=', $invDetalle->ITEM_BIEN]
        ]);
        $invDetalle->estado = false;
        $invDetalle->save();
        $lastInvDetalle = $invCab->last_detalle;
        //UPDATE CABECERA
        $invCab->cantidad           = $invCab->cantidad - $invDetalle->cantidad;
        $invCab->precio             = $lastInvDetalle->precio;
        $invCab->total              = ($invCab->cantidad) * ($lastInvDetalle->precio);
        $invCab->cantidad_saldo     = $invCab->cantidad_saldo - $invDetalle->cantidad;
        $invCab->save();
        return $invCab;
    }
    public function bien()
    {
        return $this->belongsTo(
            CatalogoBienServicio::class,
            ['TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN'],
            ['TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN']
        );
    }
    public function detalles()
    {
        return $this->hasMany(
            InventarioDetalle::class,
            ['inventario_id', 'TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN'],
            ['inventario_id', 'TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN']
        )->Ordered();
    }
    public function last_detalle()
    {
        return $this->hasOne(
            InventarioDetalle::class,
            ['inventario_id', 'TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN'],
            ['inventario_id', 'TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN']
        )->latest();
    }
    public function inventario()
    {
        return $this->belongsTo(Inventario::class);
    }
}
