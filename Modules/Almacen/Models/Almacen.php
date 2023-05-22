<?php

namespace Modules\Almacen\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class Almacen extends Model
{
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'alm_almacenes';
    protected $with         = ['centro_costo'];
    protected $appends      = ['show_btns'];

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'nombre',
        'estado',
        'empleado_id',
        'centro_costo_id',
        'fecha_reg',
        'fecha_act',
    ];

    protected $casts = [
        'estado'          => 'boolean',
        'fecha_reg'       => 'datetime:d-m-Y H:i:s',
        'fecha_act'       => 'datetime:d-m-Y H:i:s',
        'centro_costo_id' => 'integer'
    ];

    public function scopeByUserAuth($builder)
    {
        $almacenes_id = DB::table('alm_almacen_responsable')
        ->where('empleado_id','=',Auth::user()->IdEmpleado)->pluck('almacen_id');
        $builder->whereIn('id',$almacenes_id);
    }

    public function scopeWhereIsActivo($builder)
    {
        $builder->where('estado', true);
    }

    public function getResponsablesIdAttribute() : Collection
    {
        $users_id = DB::table('alm_almacen_responsable')
        ->where('almacen_id',$this->id)->pluck('empleado_id');
        return $users_id;
    }

    public function getShowBtnsAttribute()
    {
        $btns = (object)['edit' => false, 'delete' => false];
        if ($this->id == 1) return $btns;
        if (Auth::check()) {
            $btns->edit = $this->empleado_id == Auth::user()->IdEmpleado || Auth::user()->is_admin;
        }
        return $btns;
    }

    /**
     * The responsables that belong to the almacen.
     */
    public function responsables()
    {
        $database = $this->getConnection()->getDatabaseName();
        return $this->belongsToMany('App\User', "$database.dbo.alm_almacen_responsable", "almacen_id", "empleado_id", "id", "IdEmpleado");
    }
    /**
     * The inventarios that belong to the almacen.
     */
    public function inventarios()
    {
        return $this->hasMany(Inventario::class);
    }
    /**
     * The centro de costo that belong to the almacen.
     */
    public function centro_costo()
    {
        return $this->belongsTo(CentroCosto::class,);
    }
}
