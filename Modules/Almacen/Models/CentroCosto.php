<?php

namespace Modules\Almacen\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CentroCosto extends Model
{
    protected $dateFormat   = 'd-m-Y H:i:s';
    public $timestamps = false;
    const CREATED_AT        = 'fecha_reg';
    const UPDATED_AT        = 'fecha_act';
    protected $table        = 'alm_centros_costo';

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'nombre',
        'empleado_id',
        'estado',
    ];

    public function scopeByUserAuth($builder)
    {
        $almacenes_id = DB::table('alm_almacen_responsable')
        ->where('empleado_id','=',Auth::user()->IdEmpleado)->pluck('almacen_id');
        $centros_costo_id = DB::table('alm_almacenes')->whereIn('id',$almacenes_id)->pluck('centro_costo_id');
        $builder->whereIn('id',$centros_costo_id);
    }
    public function scopeByUserNotAuth($builder)
    {
        $almacenes_id = DB::table('alm_almacen_responsable')
        ->where('empleado_id','=',Auth::user()->IdEmpleado)->pluck('almacen_id');
        $centros_costo_id = DB::table('alm_almacenes')->whereIn('id',$almacenes_id)->pluck('centro_costo_id');
        $builder->whereNotIn('id',$centros_costo_id);
    }

    public function almacenes()
    {
        return $this->hasMany(CentroCosto::class,'centro_costo_id');
    }
}
