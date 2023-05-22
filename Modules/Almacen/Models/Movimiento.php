<?php

namespace Modules\Almacen\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Awobaz\Compoships\Compoships;
use Illuminate\Support\Facades\DB;
use Modules\Almacen\Helpers\MovimientoNeedle;

class Movimiento extends Model
{
    use Compoships;

    protected $dateFormat   = 'd-m-Y H:i:s';
    public $timestamps      = true;
    protected $table        = 'alm_movimientos';
    protected $with         = ['estado', 'tipo_concepto', 'tipo_documento', 'solicitud'];
    protected $appends      = ['show_btns', 'fecha_creacion_text', 'origen_text', 'destino_text', 'tipo_movimiento_text', 'empleado_full_name', 'emp_responsable_full_name'];

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'inventario_origen_id',
        'inventario_destino_id',
        'tipo_movimiento',
        'tipo_concepto_id',
        'tipo_documento_id',
        'estado_movimiento_id',
        'empleado_responsable_id',
        'empleado_id',
        'solicitud_id',
        'codigo_documento',
        'descripcion',
    ];

    protected $casts = [
        'inventario_origen_id'   => 'integer',
        'inventario_destino_id'  => 'integer',
        'tipo_concepto_id'       => 'integer',
        'tipo_documento_id'      => 'integer',
        'estado_movimiento_id'   => 'integer',
        'empleado_id'            => 'integer',
        'empleado_responsable_id' => 'integer',
        'solicitud_id'           => 'integer',
    ];

    public function scopeByUserAuth($builder)
    {
        $inventario_ids = DB::table('alm_almacen_responsable AS alm_res')
            ->join('alm_inventarios AS inv', 'alm_res.almacen_id', 'inv.almacen_id')
            ->where('alm_res.empleado_id', '=', Auth::user()->IdEmpleado)->pluck('inv.id');

        $builder->whereIn('inventario_origen_id', $inventario_ids)->orWhereIn('inventario_destino_id', $inventario_ids);
    }

    public function getFechaCreacionTextAttribute()
    {
        return $this->created_at->format('Y-m-d H:i:s');
    }

    public function getEmpleadoFullNameAttribute()
    {
        return $this->empleado->full_name;
    }

    public function getEmpResponsableFullNameAttribute()
    {
        return isset($this->emp_responsable->full_name) ? $this->emp_responsable->full_name : null;
    }

    public function getTipoMovimientoTextAttribute()
    {
        return $this->tipo_movimiento === 'S' ? 'SALIDA' : 'ENTRADA';
    }

    public function getOrigenTextAttribute()
    {
        if ($this->inventario_origen_id === 1) {
            return 'SIN INVENTARIO';
        } else {
            $inv = $this->inventario_origen;
            $alm = $inv->almacen;
            $centro_costo = $alm->centro_costo;
            return "$centro_costo->nombre - $alm->nombre - INVENTARIO.N°.$inv->numero_inventario";
        }
    }

    public function getDestinoTextAttribute()
    {
        if ($this->inventario_destino_id === 1) {
            return 'SIN INVENTARIO';
        } else {
            $inv = $this->inventario_destino;
            $alm = $inv->almacen;
            $centro_costo = $alm->centro_costo;
            return "$centro_costo->nombre - $alm->nombre - INVENTARIO.N°.$inv->numero_inventario";
        }
    }

    public function getShowBtnsAttribute()
    {
        $btns = (object)['edit' => false, 'delete' => false];
        if (Auth::check()) {
            $is_nullify = $this->estado_movimiento_id == 2;
            $btns->delete =  /*(Auth()->user()->IdEmpleado == $this->empleado_id) &&*/ (is_null($this->solicitud_id)) && !$is_nullify;
            // $btns->edit =  (Auth()->user()->IdEmpleado == $this->solicitud->empleado_solicita_id) && ($this->solicitud->estado_solicitud_id == 1);
        }
        return $btns;
    }

    public function inventario_origen()
    {
        return $this->belongsTo(Inventario::class, 'inventario_origen_id');
    }

    public function inventario_destino()
    {
        return $this->belongsTo(Inventario::class, 'inventario_destino_id');
    }

    public function tipo_concepto()
    {
        return $this->belongsTo(TipoConcepto::class);
    }

    public function tipo_documento()
    {
        return $this->belongsTo(TipoDocumento::class);
    }

    public function estado()
    {
        return $this->belongsTo(EstadoMovimiento::class, 'estado_movimiento_id');
    }

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class);
    }
    public function detalles()
    {
        return $this->hasMany(MovimientoDetalle::class);
    }

    public function empleado()
    {
        return $this->belongsTo(User::class, 'empleado_id', 'IdEmpleado')->DefaultSelect();
    }

    public function emp_responsable()
    {
        return $this->belongsTo(User::class, 'empleado_responsable_id', 'IdEmpleado')->DefaultSelect();
    }

    public static function TiposMovimiento()
    {
        return [['value' => 'E', 'text' => 'ENTRADA'], ['value' => 'S', 'text' => 'SALIDA']];
    }

    /**
     * ADD NEW MOVIMIENTO WITH DETAILS
     *
     * @param  MovimientoNeedle $data
     * @return Movimiento
     */
    public static function AddNewMovimiento(MovimientoNeedle $data)
    {
        $maxId =  Movimiento::max('id');
        $data->id = (int) $maxId + 1;
        DB::unprepared('SET IDENTITY_INSERT alm_movimientos ON');
        $movimiento = Movimiento::create($data->toArray());
        DB::unprepared('SET IDENTITY_INSERT alm_movimientos OFF');
        foreach ($data->detalles as $key => $detalle) {
            $detalle->movimiento_id = $movimiento->id;
            $det = MovimientoDetalle::AddNewDetail($detalle, $movimiento);
            auditStore('alm_movimiento_detalles','Registro',$det->id,$det->toJson(), false);
        }
        return $movimiento;
    }

    /**
     * Nullify INVENTARIOCABECERA WITH REMOVED DETAIL
     *
     * @return InventarioCabecera
     */
    public function Nullify()
    {
        $this->estado_movimiento_id = 2;
        $this->save();

        foreach ($this->detalles as $key => $detalle) {
            $detalle->NullifyDetail();
        }
    }
}
