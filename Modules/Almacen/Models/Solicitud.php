<?php

namespace Modules\Almacen\Models;

use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    protected $dateFormat   = 'd-m-Y H:i:s';
    public $timestamps      = true;
    protected $table        = 'alm_solicitudes';
    protected $with         = ['centro_costo_solicita','centro_costo_responde'];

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
