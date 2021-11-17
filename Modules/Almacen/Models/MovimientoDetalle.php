<?php

namespace Modules\Almacen\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Modules\Almacen\Models\SIGA\CatalogoBienServicio;
use Awobaz\Compoships\Compoships;
use Illuminate\Support\Facades\DB;

class MovimientoDetalle extends Model
{
    use Compoships;

    protected $dateFormat   = 'd-m-Y H:i:s';
    public $timestamps      = false;
    protected $table        = 'alm_movimiento_detalles';
    // protected $with         = ['bien'];
    protected $appends      = ['show_btns', 'NOMBRE_ITEM'];

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'movimiento_id',
        'TIPO_BIEN',
        'GRUPO_BIEN',
        'CLASE_BIEN',
        'FAMILIA_BIEN',
        'ITEM_BIEN',
        'fecha_vencimiento',
        'cantidad',
        'precio'
    ];

    protected $casts = [
        /*'inventario_origen_id'   => 'integer',
        'inventario_destino_id'  => 'integer',
        'tipo_concepto_id'       => 'integer',
        'tipo_documento_id'      => 'integer',
        'estado_movimiento_id'   => 'integer',
        'empleado_id'            => 'integer',
        'solicitud_id'           => 'integer',*/];

    public function getNOMBREITEMAttribute()
    {
        return $this->bien->NOMBRE_ITEM;
    }

    public function getShowBtnsAttribute()
    {
        $btns = (object)['edit' => false, 'delete' => false];
        if (Auth::check()) {
            // $btns->delete =  (Auth()->user()->IdEmpleado == $this->solicitud->empleado_solicita_id) && ($this->solicitud->estado_solicitud_id == 1);
            //$btns->edit =  (Auth()->user()->IdEmpleado == $this->solicitud->empleado_solicita_id) && ($this->solicitud->estado_solicitud_id == 1);
        }
        return $btns;
    }

    public function movimiento()
    {
        return $this->belongsTo(Movimiento::class);
    }

    public function bien()
    {
        return $this->belongsTo(
            CatalogoBienServicio::class,
            ['TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN'],
            ['TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN']
        );
    }

    public static function TiposMovimiento()
    {
        return [['value' => 'E', 'text' => 'ENTRADA'], ['value' => 'S', 'text' => 'SALIDA']];
    }

    /**
     * UPDATE INVENTARIOCABECERA WITH NEW DETAIL
     *
     * @param array $detalle
     * @param Movimiento $movimiento
     * @return bool
     */
    public static function AddNewDetail(array $detalleData, Movimiento $movimiento)
    {
        unset($detalleData['id']);
        $detalle = MovimientoDetalle::create($detalleData);
        /**INCREMENT SALDO */
        $bienSiga = (object)[
            'TIPO_BIEN'    => $detalle->TIPO_BIEN,
            'GRUPO_BIEN'   => $detalle->GRUPO_BIEN,
            'CLASE_BIEN'   => $detalle->CLASE_BIEN,
            'FAMILIA_BIEN' => $detalle->FAMILIA_BIEN,
            'ITEM_BIEN'    => $detalle->ITEM_BIEN
        ];
        if ($movimiento->tipo_movimiento === 'S') {
            Saldo::OutcomeItem($movimiento->inventario_origen_id, $bienSiga, $detalleData['cantidad'], $detalleData['precio']);
        } else {
            Saldo::IncomeItem($movimiento->inventario_origen_id, $bienSiga, $detalleData['cantidad'], $detalleData['precio']);
        }
    }
    public static function NullifyDetail(array $data)
    {
        $InvDetalle = MovimientoDetalle()::find($data['id']);
        /**DECREMENT */
        InventarioCabecera::InventarioDetailNullify($InvDetalle);
        $bienSiga = collect([
            'TIPO_BIEN'    => $InvDetalle->TIPO_BIEN,
            'GRUPO_BIEN'   => $InvDetalle->GRUPO_BIEN,
            'CLASE_BIEN'   => $InvDetalle->CLASE_BIEN,
            'FAMILIA_BIEN' => $InvDetalle->FAMILIA_BIEN,
            'ITEM_BIEN'    => $InvDetalle->ITEM_BIEN
        ]);
        Saldo::OutcomeItem($InvDetalle->inventario_id, $bienSiga, $data['cantidad'], $data['precio']);
    }
}
