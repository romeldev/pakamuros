<?php

namespace Modules\Almacen\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Solicitud extends Model
{
    protected $dateFormat   = 'd-m-Y H:i:s';
    public $timestamps      = true;
    protected $table        = 'alm_solicitudes';
    protected $with         = ['centro_costo_solicita','centro_costo_responde'];
    protected $appends      = ['show_btns'];

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'empleado_solicita_id',
        'empleado_responde_id',
        'centro_costo_solicita_id',
        'centro_costo_solicitado_id',
        'estado_solicitud_id',
        'tipo_solicitud',
        'descripcion_solicitud',
        'descripcion_respuesta',
        'fecha_respuesta',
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
    public function centro_costo_solicita()
    {
        return $this->belongsTo(CentroCosto::class,'centro_costo_solicita_id');
    }
    /**
     * The centro de costo that belong to the almacen.
     */
    public function centro_costo_responde()
    {
        return $this->belongsTo(CentroCosto::class,'centro_costo_responde_id');
    }
    public function estado_solicitud()
    {
        return $this->hasOne(EstadoSolicitud::class,'estado_solicitud_id');
    }
}
