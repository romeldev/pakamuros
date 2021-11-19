<?php

namespace Modules\Almacen\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Builder;

class Solicitud extends Model
{
    use Compoships;

    protected $dateFormat   = 'd-m-Y H:i:s';
    public $timestamps      = true;
    protected $table        = 'alm_solicitudes';
    protected $with         = ['centro_costo_solicita', 'centro_costo_solicitado', 'estado_solicitud'];
    protected $appends      = ['show_btns', 'fecha_creacion_text', 'fecha_respuesta_text', 'tipo_solicitud_text'];

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'solicitud_id',
        'nro_solicitud_por_centro_costo',
        'empleado_solicita_id',
        'empleado_responde_id',
        'centro_costo_solicita_id',
        'centro_costo_solicitado_id',
        'estado_solicitud_id',
        'tipo_solicitud_id',
        'nro_referencia',
        'descripcion_solicitud',
        'descripcion_respuesta',
        'fecha_respuesta',
    ];

    protected $casts = [
        'fecha_respuesta'            => 'datetime:d-m-Y H:i:s',
        'centro_costo_solicita_id'   => 'integer',
        'centro_costo_solicitado_id' => 'integer',
        'estado_solicitud_id'        => 'integer',
        'tipo_solicitud_id'          => 'integer',
    ];

    protected static function booted()
    {
        static::addGlobalScope('isbien', function (Builder $builder) {
            $builder->orderBy('id','desc');
        });
    }

    public function getFechaCreacionTextAttribute()
    {
        return $this->created_at->format('Y-m-d H:i:s');
    }
    public function getFechaRespuestaTextAttribute()
    {
        return $this->fecha_respuesta;
    }
    public function getTipoSolicitudTextAttribute()
    {
        return $this->tipo_solicitud->nombre;
    }
    public function getShowBtnsAttribute()
    {
        $btns = (object)['edit' => false,'answer' => false];
        if (Auth::check()) {
            $almacenes_id = DB::table('alm_almacen_responsable')
                ->where('empleado_id', '=', Auth::user()->IdEmpleado)->pluck('almacen_id');
            $centros_costo_id = DB::table('alm_almacenes')->whereIn('id', $almacenes_id)->pluck('centro_costo_id');
            $btns->edit = in_array($this->centro_costo_solicita_id, $centros_costo_id->toArray());
            $btns->answer = in_array($this->centro_costo_solicitado_id, $centros_costo_id->toArray());
        }
        return $btns;
    }

    /**
     * The centro de costo that belong to the almacen.
     */
    public function centro_costo_solicita()
    {
        return $this->belongsTo(CentroCosto::class, 'centro_costo_solicita_id');
    }
    /**
     * The centro de costo that belong to the almacen.
     */
    public function centro_costo_solicitado()
    {
        return $this->belongsTo(CentroCosto::class, 'centro_costo_solicitado_id');
    }

    public function tipo_solicitud()
    {
        return $this->belongsTo(TipoSolicitud::class, 'tipo_solicitud_id');
    }

    public function estado_solicitud()
    {
        return $this->belongsTo(EstadoSolicitud::class, 'estado_solicitud_id');
    }

    public function detalles()
    {
        return $this->hasMany(SolicitudDetalleCab::class);
    }
}
