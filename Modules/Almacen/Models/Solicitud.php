<?php

namespace Modules\Almacen\Models;

use App\User;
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
        'empleado_responsable_id', //empleado responsable de recepcionar los productos que salen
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

    public function getInvRequiereTextAttribute()
    {
        return $this->inventario_requiere->full_name;
    }

    public function getInvRequeridoTextAttribute()
    {
        return isset($this->inventario_requerido->full_name) ? $this->inventario_requerido->full_name : null;
    }

    public function getFechaRespuestaTextAttribute()
    {
        return substr($this->fecha_respuesta,0,19);
    }
    public function getEmpSolicitaTextAttribute()
    {
        return $this->empleado_solicita->full_name;
    }
    public function getEmpRespondeTextAttribute()
    {
        return isset($this->empleado_responde->full_name) ? $this->empleado_responde->full_name : null;
    }
    public function getTipoSolicitudTextAttribute()
    {
        return $this->tipo_solicitud->nombre;
    }
    public function getShowBtnsAttribute()
    {
        $btns = (object)[
            'edit' => false,
            'answer' => false,
            'editAnswer' => false,
            'delete' => false,
            'return' => false,
        ];
        if (Auth::check()) {
            $centros_costo_id     = CentroCosto::ByUserAuth()->pluck('id');
            $is_empleado_resp     = is_null($this->empleado_responde_id) ? false : ($this->empleado_responde_id == Auth::user()->IdEmpleado);
            $is_resp_cc_requiere  = $centros_costo_id->contains($this->centro_costo_requiere_id);
            $is_resp_cc_requerido = $centros_costo_id->contains($this->centro_costo_requerido_id);
            $is_pendiente         = $this->estado_solicitud_id == 1;
            $is_definitivo        = $this->estado_solicitud_id == 5;
            $is_devolucion        = $this->tipo_solicitud_id   == 2;
            $is_discharge         =  $this->estado_solicitud->is_discharge;
            $have_sol_dev         = $this->tipo_solicitud_id == 1 ? isset($this->solicitud_devolucion) : false;

            $btns->edit       = $is_resp_cc_requiere && $is_pendiente /*|| Auth::user()->is_admin*/;
            $btns->delete     = $is_resp_cc_requiere && $is_pendiente;
            $btns->answer     = $is_resp_cc_requerido && $is_pendiente;
            $btns->editAnswer = $is_resp_cc_requerido && $is_empleado_resp && $is_discharge && !$have_sol_dev && !$is_definitivo;
            $btns->return     = !$is_devolucion && $is_resp_cc_requerido && $is_empleado_resp && $is_discharge && !$have_sol_dev && !$is_definitivo;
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
    public function solicitud_devolucion()
    {
        return $this->hasOne(Solicitud::class,'solicitud_id');
    }

    public function solicitud_requerimiento()
    {
        return $this->belongsTo(Solicitud::class,'solicitud_id');
    }

    public function empleado_solicita()
    {
        return $this->belongsTo(User::class,'empleado_solicita_id','IdEmpleado')->DefaultSelect();
    }

    public function empleado_responde()
    {
        return $this->belongsTo(User::class,'empleado_responde_id','IdEmpleado')->DefaultSelect();
    }

    public function empleado_responsable()
    {
        return $this->belongsTo(User::class,'empleado_responsable_id','IdEmpleado')->DefaultSelect();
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

        $state_input = EstadoSolicitud::find($data['estado_solicitud_id']);
        if ($state_input->is_discharge) {
            $movNeedle = $this->addRespuestaDetails($data['detalles']);
        }

        return $this;
    }
    /**
     * UPDATE RESPUESTA TO SOLICITUD
     *
     * @param  array $data
     * @return Solicitud
     */
    public function UpdateRespuesta(array $data)
    {
        $this->descripcion_respuesta   = $data['descripcion_respuesta'];
        $this->empleado_responsable_id   = $data['empleado_responsable_id'];
        $this->save();

        $state_input = EstadoSolicitud::find($data['estado_solicitud_id']);
        if ($state_input->is_discharge) {
            $movNeedle = $this->addRespuestaDetails($data['detalles']);
        }

        return $this;
    }

    private function addRespuestaDetails(array $detalles): MovimientoNeedle
    {
        $count_completed = 0;
        $movNeedle = $this->generateMovNeedle();
        foreach ($detalles as $key => $valueCab) {
            $detailCab = SolicitudDetalleCab::findOrFail($valueCab['id']);
            $detailCab->cantidad_atendida = $valueCab['cantidad_atendida'];
            $detailCab->save();
            $count_completed +=  $detailCab->cantidad_atendida == $detailCab->cantidad_solicitada ? 1: 0;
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
        $is_competed = $count_completed == count($detalles);
        if ($is_competed && $this->tipo_solicitud_id == 2) {
            $this->estado_solicitud_id = 3;
            $this->solicitud_requerimiento->estado_solicitud_id = 3;
            $this->solicitud_requerimiento->save();
            $this->save();
        }
        //MOVIMIENTO DE SALIDA
        Movimiento::AddNewMovimiento($movNeedle);
        //MOVIMIENTO DE ENTRADA
        $movNeedle->tipo_movimiento = 'E';
        Movimiento::AddNewMovimiento($movNeedle);

        return $movNeedle;
    }

    private function generateMovNeedle()
    {
        return  new MovimientoNeedle(
            [
                'inventario_origen_id'   => $this->inventario_requerido_id,
                'inventario_destino_id'  => $this->inventario_requiere_id,
                'tipo_movimiento'        => 'S',
                'tipo_concepto_id'       => $this->tipo_solicitud_id == 2 ? 3 :2,
                'tipo_documento_id'      => 2,
                'estado_movimiento_id'   => 1,
                'empleado_id'            => (int) Auth()->user()->IdEmpleado,
                'empleado_responsable_id'=> $this->empleado_responsable_id,
                'solicitud_id'           => $this->id,
                'codigo_documento'       => $this->nro_referencia,
                'descripcion'            => $this->descripcion_respuesta,
            ]
        );
    }
}
