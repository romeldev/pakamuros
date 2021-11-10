<?php

namespace Modules\Almacen\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class SolicitudDetalle extends Model
{
    protected $dateFormat   = 'd-m-Y H:i:s';
    public $timestamps      = false;
    protected $table        = 'alm_solicitud_detalles';
    protected $with         = ['centro_costo_solicita', 'centro_costo_responde'];
    protected $appends      = ['show_btns'];

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'solicitud_id',
        'TIPO_BIEN',
        'GRUPO_BIEN',
        'CLASE_BIEN',
        'FAMILIA_BIEN',
        'ITEM_BIEN',
        'cantidad_solicitada',
        'cantidad_entregada',
        'precio',
    ];

    protected $casts = [
        'fecha_respuesta'       => 'datetime:d-m-Y H:i:s',
    ];

    public function getShowBtnsAttribute()
    {
        $btns = (object)['edit' => false];
        if (!Auth::check()) {
            $inventario_ids = DB::table('alm_almacen_responsable AS alm_res')
                ->join('alm_inventarios AS inv', 'alm_res.almacen_id', 'inv.almacen_id')
                ->where('alm_res.empleado_id', '=', Auth::user()->IdEmpleado)->pluck('inv.id');
            $btns->edit = in_array($this->inventario_id, $inventario_ids->toArray());
        }
        return $btns;
    }

    /**
     * The centro de costo that belong to the almacen.
     */
    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class);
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
