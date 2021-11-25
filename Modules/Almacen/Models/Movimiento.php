<?php

namespace Modules\Almacen\Models;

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
    protected $appends      = ['show_btns', 'fecha_creacion_text', 'origen_text', 'destino_text', 'tipo_movimiento_text'];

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
            return "$centro_costo->nombre - $alm->nombre - INVENTARIO N° $inv->numero_inventario";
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
            return "$centro_costo->nombre - $alm->nombre - INVENTARIO N° $inv->numero_inventario";
        }
    }

    public function getShowBtnsAttribute()
    {
        $btns = (object)['edit' => false, 'delete' => false];
        if (Auth::check()) {
            //$btns->delete =  (Auth()->user()->IdEmpleado == $this->solicitud->empleado_solicita_id) && ($this->solicitud->estado_solicitud_id == 1);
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
            MovimientoDetalle::AddNewDetail($detalle, $movimiento);
        }
        return $movimiento;
    }
    /**
     * UPDATE MOVIMIENTO WITH NEW DETAIL
     *
     * @param MovimientoDetalle $movDetalle
     * @return Movimiento
     */
    public static function MovimientoDetailAdded(MovimientoDetalle $movDetalle)
    {
        $movQuery = Movimiento::where([
            ['inventario_id', '=', $movDetalle->inventario_id],
            ['TIPO_BIEN', '=', $movDetalle->TIPO_BIEN],
            ['GRUPO_BIEN', '=', $movDetalle->GRUPO_BIEN],
            ['CLASE_BIEN', '=', $movDetalle->CLASE_BIEN],
            ['FAMILIA_BIEN', '=', $movDetalle->FAMILIA_BIEN],
            ['ITEM_BIEN', '=', $movDetalle->ITEM_BIEN]
        ]);
        $mov = null;
        if (!$movQuery->first()) {
            $mov = new InventarioCabecera;
            $mov->inventario_id      = $movDetalle->inventario_id;
            $mov->TIPO_BIEN          = $movDetalle->TIPO_BIEN;
            $mov->GRUPO_BIEN         = $movDetalle->GRUPO_BIEN;
            $mov->CLASE_BIEN         = $movDetalle->CLASE_BIEN;
            $mov->FAMILIA_BIEN       = $movDetalle->FAMILIA_BIEN;
            $mov->ITEM_BIEN          = $movDetalle->ITEM_BIEN;
            $mov->cantidad           = $movDetalle->cantidad;
            $mov->precio             = $movDetalle->precio;
            $mov->total              = ($mov->cantidad) * ($movDetalle->precio);
            $mov->cantidad_saldo     = $movDetalle->cantidad;
            $mov->save();
        } else {
            $mov = $movQuery->lockForUpdate()->first();
            $mov->cantidad           +=  $movDetalle->cantidad;
            $mov->precio             = $movDetalle->precio;
            $mov->total              = ($mov->cantidad) * ($movDetalle->precio);
            $mov->cantidad_saldo     +=  $movDetalle->cantidad;
            $mov->save();
        }
        return $mov;
    }
    /**
     * UPDATE INVENTARIOCABECERA WITH REMOVED DETAIL
     *
     * @param InventarioDetalle $invDetalle
     * @return InventarioCabecera
     */
    public static function InventarioDetailRemoved(InventarioDetalle $invDetalle)
    {
        $invCab = InventarioCabecera::firstWhere([
            ['inventario_id', '=', $invDetalle->inventario_id],
            ['TIPO_BIEN', '=', $invDetalle->TIPO_BIEN],
            ['GRUPO_BIEN', '=', $invDetalle->GRUPO_BIEN],
            ['CLASE_BIEN', '=', $invDetalle->CLASE_BIEN],
            ['FAMILIA_BIEN', '=', $invDetalle->FAMILIA_BIEN],
            ['ITEM_BIEN', '=', $invDetalle->ITEM_BIEN]
        ]);

        $invDetalleTemp = clone $invDetalle;
        if ($invCab->detalles->count() > 1) {
            $invDetalle->delete();
            $lastInvDetalle = $invCab->last_detalle;
            //UPDATE CABECERA
            $invCab->cantidad           = $invCab->cantidad - $invDetalleTemp->cantidad;
            $invCab->precio             = $lastInvDetalle->precio;
            $invCab->total              = ($invCab->cantidad) * ($lastInvDetalle->precio);
            $invCab->cantidad_saldo     = $invCab->cantidad_saldo + $invDetalleTemp->cantidad;
            $invCab->save();
        } else {
            $invDetalle->delete();
            $invCab->delete();
        }
        return $invCab;
    }
    /**
     * Nullify INVENTARIOCABECERA WITH REMOVED DETAIL
     *
     * @param InventarioDetalle $invDetalle
     * @return InventarioCabecera
     */
    public static function InventarioDetailNullify(InventarioDetalle $invDetalle)
    {
        $invCab = InventarioCabecera::firstWhere([
            ['inventario_id', '=', $invDetalle->inventario_id],
            ['TIPO_BIEN', '=', $invDetalle->TIPO_BIEN],
            ['GRUPO_BIEN', '=', $invDetalle->GRUPO_BIEN],
            ['CLASE_BIEN', '=', $invDetalle->CLASE_BIEN],
            ['FAMILIA_BIEN', '=', $invDetalle->FAMILIA_BIEN],
            ['ITEM_BIEN', '=', $invDetalle->ITEM_BIEN]
        ]);
        $invDetalle->estado = false;
        $invDetalle->save();
        $lastInvDetalle = $invCab->last_detalle;
        //UPDATE CABECERA
        $invCab->cantidad           = $invCab->cantidad - $invDetalle->cantidad;
        $invCab->precio             = $lastInvDetalle->precio;
        $invCab->total              = ($invCab->cantidad) * ($lastInvDetalle->precio);
        $invCab->cantidad_saldo     = $invCab->cantidad_saldo - $invDetalle->cantidad;
        $invCab->save();
        return $invCab;
    }
}
