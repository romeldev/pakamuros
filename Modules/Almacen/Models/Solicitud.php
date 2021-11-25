<?php

namespace Modules\Almacen\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Builder;
use Modules\Almacen\Helpers\MovimientoNeedle;
use Modules\Almacen\Helpers\SIGAPK;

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
        'centro_costo_requiere_id',
        'centro_costo_requerido_id',
        'inventario_requiere_id',
        'inventario_requerido_id',
        'estado_solicitud_id',
        'tipo_solicitud_id',
        'nro_referencia',
        'descripcion_solicitud',
        'descripcion_respuesta',
        'fecha_respuesta',
    ];

    protected $casts = [
        'empleado_responde_id'       => 'integer',
        'centro_costo_requiere_id'   => 'integer',
        'centro_costo_requerido_id'  => 'integer',
        'inventario_requiere_id'     => 'integer',
        'inventario_requerido_id'    => 'integer',
        'estado_solicitud_id'        => 'integer',
        'tipo_solicitud_id'          => 'integer',
    ];

    protected static function booted()
    {
        static::addGlobalScope('isbien', function (Builder $builder) {
            $builder->orderBy('id', 'desc');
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
        $btns = (object)['edit' => false, 'answer' => false, 'editAnswer' => false, 'delete' => false];
        if (Auth::check()) {
            $almacenes_id = DB::table('alm_almacen_responsable')
                ->where('empleado_id', '=', Auth::user()->IdEmpleado)->pluck('almacen_id');
            $is_empleado_resp = is_null($this->empleado_responde_id) ? true : ($this->empleado_responde_id == Auth::user()->IdEmpleado);
            $centros_costo_id = DB::table('alm_almacenes')->whereIn('id', $almacenes_id)->pluck('centro_costo_id');
            $btns->edit       = in_array($this->centro_costo_requiere_id, $centros_costo_id->toArray()) && $this->estado_solicitud_id == 1;
            $btns->delete     = in_array($this->centro_costo_requiere_id, $centros_costo_id->toArray()) && $this->estado_solicitud_id == 1;
            $btns->answer     = in_array($this->centro_costo_requerido_id, $centros_costo_id->toArray());
            $btns->editAnswer = in_array($this->centro_costo_requerido_id, $centros_costo_id->toArray()) && $is_empleado_resp;
        }
        return $btns;
    }

    /**
     * The centro de costo that belong to the almacen.
     */
    public function centro_costo_solicita()
    {
        return $this->belongsTo(CentroCosto::class, 'centro_costo_requiere_id');
    }
    /**
     * The centro de costo that belong to the almacen.
     */
    public function centro_costo_solicitado()
    {
        return $this->belongsTo(CentroCosto::class, 'centro_costo_requerido_id');
    }

    public function inventario_requiere()
    {
        return $this->belongsTo(Inventario::class, 'inventario_requiere_id');
    }

    public function inventario_requerido()
    {
        return $this->belongsTo(Inventario::class, 'inventario_requerido_id');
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

    /**
     * ADD RESPUESTA TO SOLICITUD
     *
     * @param  array $data
     * @return Solicitud
     */
    public function AddRespuesta(array $data)
    {
        $this->estado_solicitud_id     = $data['estado_solicitud_id'];
        $this->nro_referencia          = $data['nro_referencia'];
        $this->descripcion_respuesta   = $data['descripcion_respuesta'];
        $this->inventario_requerido_id = $data['inventario_requerido_id'];
        $this->empleado_responde_id    = (int) Auth()->user()->IdEmpleado;
        $this->fecha_respuesta         = Carbon::now()->format('d-m-Y H:i:s');
        $this->save();

        $movNeedle = $this->generateMovNeedle();

        foreach ($data['detalles'] as $key => $valueCab) {
            $detailCab = SolicitudDetalleCab::findOrFail($valueCab['id']);
            $detailCab->cantidad_atendida = $valueCab['cantidad_atendida'];
            $detailCab->save();
            $sigaPK = (new SIGAPK($detailCab->toArray()))->toArray();
            if (count($valueCab['detalles']) > 0) {
                foreach ($valueCab['detalles'] as $key => $value) {
                    if (is_null($value['id'])) {
                        $detail = SolicitudDetalle::AddNewDetalle($value);
                        $to_merge = [
                            'cantidad' => $detail->cantidad_atendida,
                            'precio'   => $detail->precio,
                        ];
                        $movNeedle->addDetalle(array_merge($sigaPK, $to_merge));
                    }
                }
            } else {
                if ($detailCab->cantidad_solicitada == $detailCab->cantidad_atendida) {
                    $detail = SolicitudDetalle::AddNewDetalle([
                        'solicitud_detalle_id' => $detailCab->id,
                        'cantidad_atendida'    => $detailCab->cantidad_atendida,
                        'precio'               => $detailCab->precio,
                    ]);
                    $to_merge = [
                        'cantidad' => $detail->cantidad_atendida,
                        'precio'   => $detail->precio,
                    ];
                    $movNeedle->addDetalle(array_merge($sigaPK, $to_merge));
                }
            }
        }

        Movimiento::AddNewMovimiento($movNeedle);
    }

    public function generateMovNeedle()
    {
        return  new MovimientoNeedle(
            [
                'inventario_origen_id'   => $this->inventario_requerido_id,
                'inventario_destino_id'  => $this->inventario_requiere_id,
                'tipo_movimiento'        => 'S',
                'tipo_concepto_id'       => 2,
                'tipo_documento_id'      => 2,
                'estado_movimiento_id'   => 1,
                'empleado_id'            => (int) Auth()->user()->IdEmpleado,
                'solicitud_id'           => $this->id,
                'codigo_documento'       => $this->nro_referencia,
                'descripcion'            => $this->descripcion_respuesta,
            ]
        );
    }
}
