<?php

namespace Modules\Almacen\Models;

use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Model;
use Modules\Almacen\Models\SIGA\CatalogoBienServicio;
use App\Traits\HasCompositePrimaryKey;

class InventarioDetalle extends Model
{
    use HasCompositePrimaryKey,Compoships;
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'alm_inventario_detalles';
    protected $primaryKey   = ['inventario_id','TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN','lote','fecha_vencimiento'];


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
        'lote',
        'fecha_vencimiento',
        'cantidad',
        'precio',
        'codigo_registro',
        'cantidad_saldo',
        'cantidad_faltante',
        'cantidad_sobrante',
    ];

    protected $casts = [
        'inventario_id'     => 'integer'
    ];

    public static function AddNewDetail(Array $data)
    {
        $InvDetalle = new InventarioDetalle;
        $InvDetalle->fill($data);
        $InvDetalle->save();
        dd($InvDetalle);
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
