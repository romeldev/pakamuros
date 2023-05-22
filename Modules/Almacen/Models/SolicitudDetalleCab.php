<?php

namespace Modules\Almacen\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Modules\Almacen\Models\SIGA\CatalogoBienServicio;
use Awobaz\Compoships\Compoships;

class SolicitudDetalleCab extends Model
{
    use Compoships;

    protected $dateFormat   = 'd-m-Y H:i:s';
    public $timestamps      = false;
    protected $table        = 'alm_solicitud_detalles_cab';
    protected $appends      = ['show_btns', 'NOMBRE_ITEM', 'max_saldo'];
    protected $with         = ['detalles'];

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'solicitud_id',
        'TIPO_BIEN',
        'GRUPO_BIEN',
        'CLASE_BIEN',
        'FAMILIA_BIEN',
        'ITEM_BIEN',
        'cantidad_solicitada',
        'cantidad_atendida',
        'cantidad_faltante',
        'cantidad_sobrante',
        'precio',
    ];

    protected $casts = [
        'fecha_respuesta'      => 'datetime:d-m-Y H:i:s',
        'precio'               => 'float',
        'cantidad_solicitada'  => 'float',
        'cantidad_atendida'    => 'float',
        'cantidad_faltante'    => 'float',
        'cantidad_sobrante'    => 'float',
        'precio'               => 'float'
    ];

    public function getNOMBREITEMAttribute()
    {
        return $this->bien->NOMBRE_ITEM;
    }

    public function getMaxSaldoAttribute()
    {
        $saldo = Saldo::where([
            ['TIPO_BIEN', $this->TIPO_BIEN],
            ['GRUPO_BIEN', $this->GRUPO_BIEN],
            ['CLASE_BIEN', $this->CLASE_BIEN],
            ['FAMILIA_BIEN', $this->FAMILIA_BIEN],
            ['ITEM_BIEN', $this->ITEM_BIEN]
        ]);

        $cc_id = $this->solicitud->centro_costo_solicitado->id;
        $inv_id = Inventario::WhereCentroCosto($cc_id)->pluck('id');
        $saldo->whereIn('inventario_id', $inv_id);
        return floatval($saldo->sum('cantidad'));
    }

    public function getShowBtnsAttribute()
    {
        $btns = (object)['edit' => false, 'answer' => true, 'delete' => false];
        $is_resp_inv_req = is_null($this->solicitud->inventario_requerido) ? true : $this->solicitud->inventario_requerido->responsables_id->contains(Auth()->user()->IdEmpleado);
        if (Auth::check()) {
            $btns->delete =  $this->solicitud->inventario_requiere->responsables_id->contains(Auth()->user()->IdEmpleado) && ($this->solicitud->estado_solicitud_id == 1);
            $btns->edit   =  $this->solicitud->inventario_requiere->responsables_id->contains(Auth()->user()->IdEmpleado) && ($this->solicitud->estado_solicitud_id == 1) || Auth::user()->is_admin;
            $btns->answer =  $is_resp_inv_req  && ($this->cantidad_solicitada > $this->cantidad_atendida);
        }
        return $btns;
    }

    /**
     * The centro de costo that belong to the almacen.
     */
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

    public function detalles()
    {
        return $this->hasMany(SolicitudDetalle::class, 'solicitud_detalle_id');
    }
}
