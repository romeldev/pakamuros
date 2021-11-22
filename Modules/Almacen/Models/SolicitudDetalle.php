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
        'solicitud_detalle_id',
        'cantidad_atendida',
        'precio'
    ];

    protected $casts = [
        'fecha_respuesta'      => 'datetime:d-m-Y H:i:s',
        'solicitud_detalle_id' => 'integer',
        'precio'               => 'float',
        'cantidad_atendida'    => 'float',
    ];

    public function getShowBtnsAttribute()
    {
        $btns = (object)['edit' => false,'delete' => false];
        if (!Auth::check()) {
            $btns->delete =  (Auth()->user()->IdEmpleado == $this->solicitud->empleado_solicita_id)&&($this->solicitud->estado_solicitud_id == 1);
            $btns->edit =  (Auth()->user()->IdEmpleado == $this->solicitud->empleado_solicita_id)&&($this->solicitud->estado_solicitud_id == 1);
        }
        return $btns;
    }

    /**
     * The centro de costo that belong to the almacen.
     */
    public function solicitud_detalle_cab()
    {
        return $this->belongsTo(SolicitudDetalleCab::class,'solicitud_detalle_id');
    }

}
