<?php

namespace Modules\Almacen\Models;

use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Model;
use Modules\Almacen\Models\SIGA\CatalogoBienServicio;
use App\Traits\HasCompositePrimaryKey;
use Illuminate\Support\Facades\DB;
use Modules\Almacen\Helpers\SIGAPK;

class InventarioDetalle extends Model
{
    use  Compoships;
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = true;
    protected $table        = 'alm_inventario_detalles';
    protected $appends      = ['total','FechaCreacionText'];


    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'inventario_id',
        'ingreso_inv_id',
        'TIPO_BIEN',
        'GRUPO_BIEN',
        'CLASE_BIEN',
        'FAMILIA_BIEN',
        'ITEM_BIEN',
        'lote',
        'cantidad',
        'precio',
        'fecha_vencimiento',
        'cantidad_saldo',
        'cantidad_faltante',
        'cantidad_sobrante',
    ];

    protected $casts = [
        'inventario_id'     => 'integer',
        'precio'            => 'numeric',
        'estado'            => 'bool',
    ];

    public function getFechaCreacionTextAttribute()
    {
        return $this->created_at->format('Y-m-d H:i:s');
    }

    public function setFechaVencimientoAttribute($value)
    {
        $this->attributes['fecha_vencimiento'] = isset($value) ? date('d-m-Y', strtotime($value)) : null;
    }

    public function scopeByUserAuth($builder)
    {
        $inventario_ids = DB::table('alm_almacen_responsable AS alm_res')
            ->join('alm_inventarios AS inv', 'alm_res.almacen_id', 'inv.almacen_id')
            ->where('alm_res.empleado_id', '=', auth()->user()->IdEmpleado)->pluck('inv.id');
        $builder->whereIn('inventario_id', $inventario_ids);
    }

    public function scopeWhereByItemName($builder, $item_name)
    {
        $keys_concat = CatalogoBienServicio::selectRaw("CONCAT(TIPO_BIEN,'-',GRUPO_BIEN,'-',CLASE_BIEN,'-',FAMILIA_BIEN,'-',ITEM_BIEN) AS keys")->where('NOMBRE_ITEM', 'like', "%$item_name%")->pluck('keys');
        $builder->whereIn(DB::raw("CONCAT(TIPO_BIEN,'-',GRUPO_BIEN,'-',CLASE_BIEN,'-',FAMILIA_BIEN,'-',ITEM_BIEN)"), $keys_concat->toArray());
    }

    public function getTotalAttribute()
    {
        return $this->cantidad * $this->precio;
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('id', 'desc');
    }

    public static function AddNewDetail(array $data)
    {
        $InvDetalle = new InventarioDetalle;
        $InvDetalle->fill($data);
        $InvDetalle->save();
        InventarioCabecera::InventarioDetailAdded($InvDetalle);
        /**INCREMENT SALDO */
        $bienSiga = new SIGAPK($InvDetalle->toArray());
        Saldo::IncomeItem($InvDetalle->inventario_id,$bienSiga,$data['cantidad'],$data['precio']);
    }
    public static function UpdateDetail(array $data)
    {
        $InvDetalle = InventarioDetalle::find($data['id']);
        InventarioCabecera::InventarioDetailRemoved($InvDetalle);
        $InvDetalle = new InventarioDetalle;
        $InvDetalle->fill($data);
        $InvDetalle->save();
        InventarioCabecera::InventarioDetailAdded($InvDetalle);
    }
    public static function NullifyDetail(array $data)
    {
        $InvDetalle = InventarioDetalle::find($data['id']);
        /**DECREMENT */
        InventarioCabecera::InventarioDetailNullify($InvDetalle);
        $bienSiga = new SIGAPK($InvDetalle->toArray());
        Saldo::OutcomeItem($InvDetalle->inventario_id,$bienSiga,$data['cantidad'],$data['precio']);
    }

    public function bien()
    {
        return $this->belongsTo(
            CatalogoBienServicio::class,
            ['TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN'],
            ['TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN']
        );
    }

    public function ingreso_inventario()
    {
        return $this->belongsTo(IngresoInventario::class,'ingreso_inv_id');
    }

    public function inventario()
    {
        return $this->belongsTo(Inventario::class);
    }
}
