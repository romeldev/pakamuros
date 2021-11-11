<?php

namespace Modules\Almacen\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Modules\Almacen\Models\SIGA\CatalogoBienServicio;
use Awobaz\Compoships\Compoships;

class SolicitudDetalle extends Model
{
    use Compoships;

    protected $dateFormat   = 'd-m-Y H:i:s';
    public $timestamps      = false;
    protected $table        = 'alm_solicitud_detalles';
   // protected $with         = ['bien'];
    protected $appends      = ['show_btns','NOMBRE_ITEM'];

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

    public function getNOMBREITEMAttribute()
    {
        $bien = CatalogoBienServicio::DefaultSelect()->firstWhere([
            ['TIPO_BIEN', '=', $this->TIPO_BIEN],
            ['GRUPO_BIEN', '=', $this->GRUPO_BIEN],
            ['CLASE_BIEN', '=', $this->CLASE_BIEN],
            ['FAMILIA_BIEN', '=', $this->FAMILIA_BIEN],
            ['ITEM_BIEN', '=', $this->ITEM_BIEN]
        ]);
        return $bien->NOMBRE_ITEM;
    }
    public function getShowBtnsAttribute()
    {
        $btns = (object)['edit' => false,'delete' => false];
        if (Auth::check()) {
            $btns->delete =  (Auth()->user()->IdEmpleado == $this->solicitud->empleado_solicita_id)&&($this->solicitud->estado_solicitud_id == 1);
            $btns->edit =  (Auth()->user()->IdEmpleado == $this->solicitud->empleado_solicita_id)&&($this->solicitud->estado_solicitud_id == 1);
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
