<?php

namespace Modules\Almacen\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Modules\Almacen\Models\SIGA\CatalogoBienServicio;
use Awobaz\Compoships\Compoships;
use Illuminate\Support\Facades\DB;

class Movimiento extends Model
{
    use Compoships;

    protected $dateFormat   = 'd-m-Y H:i:s';
    public $timestamps      = true;
    protected $table        = 'alm_movimientos';
    // protected $with         = ['bien'];
    protected $appends      = ['show_btns', 'fecha_creacion_text'];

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
        'TIPO_BIEN',
        'GRUPO_BIEN',
        'CLASE_BIEN',
        'FAMILIA_BIEN',
        'ITEM_BIEN',
        'lote',
        'fecha_vencimiento',
        'cantidad',
        'precio',
        'codigo_documento',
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

    public function getFechaCreacionTextAttribute()
    {
        return $this->created_at->format('Y-m-d H:i:s');
    }

    public function getShowBtnsAttribute()
    {
        $btns = (object)['edit' => false, 'delete' => false];
        if (Auth::check()) {
            $btns->delete =  (Auth()->user()->IdEmpleado == $this->solicitud->empleado_solicita_id) && ($this->solicitud->estado_solicitud_id == 1);
            $btns->edit =  (Auth()->user()->IdEmpleado == $this->solicitud->empleado_solicita_id) && ($this->solicitud->estado_solicitud_id == 1);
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
        return $this->belongsTo(TipoConcepto::class);
    }

    public function estado()
    {
        return $this->belongsTo(EstadoMovimiento::class);
    }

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

    public static function TiposMovimiento()
    {
        return [['value' => 'E', 'text' => 'ENTRADA'], ['value' => 'S', 'text' => 'SALIDA']];
    }
}
