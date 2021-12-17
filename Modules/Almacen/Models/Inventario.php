<?php

namespace Modules\Almacen\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Inventario extends Model
{
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'alm_inventarios';
    protected $with         = ['almacen', 'estado'];
    protected $appends      = ['full_name','show_btns'];

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'almacen_id',
        'numero_inventario',
        'fecha_cierre',
        'fecha_creacion',
        'fecha_modificacion',
        'estado_inventario_id',
        'empleado_id',
    ];

    protected $casts = [
        'fecha_cierre'         => 'datetime:d-m-Y H:i:s',
        'fecha_creacion'       => 'datetime:d-m-Y H:i:s',
        'fecha_modificacion'   => 'datetime:d-m-Y H:i:s',
        'almacen_id'           => 'integer',
        'estado_inventario_id' => 'integer',
        'empleado_id'          => 'integer',
    ];

    public function scopeByUserAuth($builder)
    {
        $almacenes_id = DB::table('alm_almacen_responsable')
            ->where('empleado_id', '=', Auth::user()->IdEmpleado)->pluck('almacen_id');
        return $builder->whereIn('almacen_id', $almacenes_id);
    }

    public function scopeByUserNotAuth($builder)
    {
        $almacenes_id = DB::table('alm_almacen_responsable')
            ->where('empleado_id', '=', Auth::user()->IdEmpleado)->pluck('almacen_id');
        return $builder->whereNotIn('almacen_id', $almacenes_id);
    }

    public function scopeDisplaySelect($builder)
    {
        return  $builder->get()->transform(function ($item) {
            return [
                'value' => $item->id,
                'text'  => $item->full_name
            ];
        });
    }

    public function scopeOrIsHidden($builder)
    {
        return $builder->orWhere('estado_inventario_id', 3);
    }

    public function scopeWhereCentroCosto($builder, $id)
    {
        $almacenes_id = DB::table('alm_almacenes')
            ->where('centro_costo_id', $id)->pluck('id');
        return $builder->whereIn('almacen_id', $almacenes_id);
    }

    public function getShowBtnsAttribute()
    {
        $btns = (object)['edit' => false, 'delete' => false];
        if ($this->id == 1) return $btns;
        if (Auth::check()) {
            $is_admin = Auth::user()->is_admin;
            $btns->edit = $this->empleado_id == Auth::user()->IdEmpleado || $is_admin;
        }
        return $btns;
    }

    public function getResponsablesIdAttribute(): Collection
    {
        return $this->almacen->responsables_id;
    }

    public function getFullNameAttribute()
    {
        if ($this->id == 1) {
            return 'SIN INVENTARIO';
        }
        return $this->almacen->centro_costo->nombre  . " - " . $this->almacen->nombre . " - " .  "INV N°" . $this->numero_inventario;
    }

    public function almacen()
    {
        return $this->belongsTo(Almacen::class);
    }
    public function estado()
    {
        return $this->belongsTo(EstadoInventario::class, 'estado_inventario_id', 'id');
    }
    public function cabecera()
    {
        return $this->belongsTo(InventarioCabecera::class);
    }
}
