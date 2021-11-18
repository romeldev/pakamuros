<?php

namespace Modules\Almacen\Models;

use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Model;
use Modules\Almacen\Models\SIGA\CatalogoBienServicio;
use App\Traits\HasCompositePrimaryKey;

class InventarioDetalle extends Model
{
    use  Compoships;
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = true;
    protected $table        = 'alm_inventario_detalles';
    protected $appends      = ['total'];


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
        'cantidad_saldo',
        'cantidad_faltante',
        'cantidad_sobrante',
    ];

    protected $casts = [
        'inventario_id'     => 'integer',
        'precio'            => 'numeric',
        'estado'            => 'bool',
    ];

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
        $bienSiga = (object)[
            'TIPO_BIEN'    => $InvDetalle->TIPO_BIEN,
            'GRUPO_BIEN'   => $InvDetalle->GRUPO_BIEN,
            'CLASE_BIEN'   => $InvDetalle->CLASE_BIEN,
            'FAMILIA_BIEN' => $InvDetalle->FAMILIA_BIEN,
            'ITEM_BIEN'    => $InvDetalle->ITEM_BIEN
        ];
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
        InventarioCabecera::InventarioDetailNullify($InvDetalle);$bienSiga = collect([
            'TIPO_BIEN'    => $InvDetalle->TIPO_BIEN,
            'GRUPO_BIEN'   => $InvDetalle->GRUPO_BIEN,
            'CLASE_BIEN'   => $InvDetalle->CLASE_BIEN,
            'FAMILIA_BIEN' => $InvDetalle->FAMILIA_BIEN,
            'ITEM_BIEN'    => $InvDetalle->ITEM_BIEN
        ]);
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
}
