<?php

namespace Modules\Almacen\Models;

use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Model;
use Modules\Almacen\Models\SIGA\CatalogoBienServicio;
use App\Traits\HasCompositePrimaryKey;

class InventarioCabecera extends Model
{
    use HasCompositePrimaryKey, Compoships;
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'alm_inventario_cabecera';
    protected $primaryKey   = ['inventario_id','TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN'];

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
        'codigo_registro',
        'cantidad_saldo',
        'cantidad_faltante',
        'cantidad_sobrante',
    ];

    protected $casts = [
        'inventario_id'           => 'integer'
    ];

    /**
     * Load a HTML string
     *
     * @param InventarioDetalle $invDetalle
     * @return void
     */
    public static function InventarioDetailAdded(InventarioDetalle $invDetalle)
    {
        $invCab = null;
        if (!$invCab = InventarioCabecera::firstWhere([
            ['inventario_id', '=', $invDetalle->inventario_id],
            ['TIPO_BIEN', '=', $invDetalle->TIPO_BIEN],
            ['GRUPO_BIEN', '=', $invDetalle->GRUPO_BIEN],
            ['CLASE_BIEN', '=', $invDetalle->CLASE_BIEN],
            ['FAMILIA_BIEN', '=', $invDetalle->FAMILIA_BIEN],
            ['ITEM_BIEN', '=', $invDetalle->ITEM_BIEN]
        ])) {
            $invCab = new InventarioCabecera;
        }
        $invCab->create([]);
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
            ['TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN'],
            ['TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN']
        );
    }
}
