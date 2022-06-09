<?php

namespace Modules\Almacen\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Awobaz\Compoships\Compoships;

class IngresoInventario extends Model
{
    use Compoships;

    protected $dateFormat   = 'd-m-Y H:i:s';
    public $timestamps      = true;
    protected $table        = 'alm_ingresos_inv';
    protected $with         = ['inventario','empleado'];
    protected $appends      = ['show_btns','fecha_creacion_text','empleado_text'];

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'inventario_id',
        'ano_eje',
        'centro_costo',
        'pecosa',
        'empleado_id',
    ];

    protected $casts = [
        'empleado_id'   => 'integer',
        'inventario_id'   => 'integer',
        'ano_eje'       => 'integer'
    ];


    public function scopeByUserAuth($builder)
    {
        $inventario_ids = DB::table('alm_almacen_responsable AS alm_res')
            ->join('alm_inventarios AS inv', 'alm_res.almacen_id', 'inv.almacen_id')
            ->where('alm_res.empleado_id', '=', Auth::user()->IdEmpleado)->pluck('inv.id');
        $builder->whereIn('inventario_id', $inventario_ids);
    }

    public function getFechaCreacionTextAttribute()
    {
        return $this->created_at->format('Y-m-d H:i:s');
    }

    public function getEmpleadoTextAttribute()
    {
        $empleado = $this->empleado;
        return "$empleado->ApellidoPaterno $empleado->ApellidoMaterno $empleado->Nombres";
    }

    public function getShowBtnsAttribute()
    {
        $btns = (object)['edit' => false,'delete'=> false];
        if (Auth::check()) {
            $almacenes_id = DB::table('alm_almacen_responsable')
                ->where('empleado_id', '=', Auth::user()->IdEmpleado)->pluck('almacen_id');
            $centros_costo_id = DB::table('alm_almacenes')->whereIn('id', $almacenes_id)->pluck('centro_costo_id');
            $btns->edit = in_array($this->centro_costo_requiere_id, $centros_costo_id->toArray()) || Auth::user()->is_admin;
            $btns->delete = in_array($this->centro_costo_requiere_id, $centros_costo_id->toArray()) || Auth::user()->is_admin;
        }
        return $btns;
    }

    public function detalles()
    {
        return $this->hasMany(InventarioDetalle::class,'ingreso_inv_id');
    }

    public function inventario()
    {
        return $this->belongsTo(Inventario::class);
    }

    public function empleado()
    {
        return $this->belongsTo('App\User','empleado_id','IdEmpleado');
    }
}
