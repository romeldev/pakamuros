<?php

namespace Modules\Almacen\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Almacen\Models\SIGA\CatalogoBienServicio;
use Awobaz\Compoships\Compoships;
use App\Traits\HasCompositePrimaryKey;
use Modules\Almacen\Helpers\SIGAPK;

class Saldo extends Model
{
    use HasCompositePrimaryKey,  Compoships;

    protected $dateFormat   = 'd-m-Y H:i:s';
    public $timestamps      = true;
    protected $table        = 'alm_saldos';
    protected $primaryKey   = ['inventario_id', 'TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN'];
    protected $with         = [];
    protected $appends      = ['show_btns', 'show_btns_in_select', 'NOMBRE_ITEM', 'max_saldo', 'inventario_text','codigo_bien'];

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'inventario_id',
        'TIPO_BIEN',
        'GRUPO_BIEN',
        'CLASE_BIEN',
        'FAMILIA_BIEN',
        'ITEM_BIEN',
        'cantidad',
        'precio',
        'total'
    ];

    protected $casts = [
        'inventario_id'     => 'integer',
        'cantidad'          => 'float',
        'precio'            => 'float',
        'total'             => 'float',
    ];

    public function getCodigoBienAttribute(){
        return $this->GRUPO_BIEN.$this->CLASE_BIEN.$this->FAMILIA_BIEN.$this->ITEM_BIEN;
    }

    public function getFechaCreacionTextAttribute()
    {
        return $this->created_at->format('Y-m-d H:i:s');
    }

    public function getNOMBREITEMAttribute()
    {
        return $this->bien->NOMBRE_ITEM;
    }

    public function getInventarioTextAttribute()
    {
        $inv = $this->inventario;
        return $inv->almacen->centro_costo->nombre . " " . $inv->almacen->nombre . " INV.N°." . $inv->numero_inventario;
    }

    public function getMaxSaldoAttribute()
    {
        return $this->cantidad;
    }

    public function getShowBtnsInSelectAttribute()
    {
        $btns = (object)['edit' => false, 'delete' => false];
        if (Auth::check()) {
            //$inventarios_id = Inventario::ByUserAuth()->pluck('id');
            $btns->edit = true; //$inventarios_id->contains($this->inventario_id);
            $btns->delete = true; //$inventarios_id->contains($this->inventario_id);
        }
        return $btns;
    }
    public function getShowBtnsAttribute()
    {
        $btns = (object)['edit' => false, 'delete' => false];
        if (Auth::check()) {
            $inventarios_id = Inventario::ByUserAuth()->pluck('id');
            $btns->edit = $inventarios_id->contains($this->inventario_id);
            $btns->delete = $inventarios_id->contains($this->inventario_id);
        }
        return $btns;
    }

    public function scopeWhereCodigoFlatten($builder, $value)
    {
        $builder->where(DB::raw("CONCAT(GRUPO_BIEN,CLASE_BIEN,FAMILIA_BIEN,ITEM_BIEN)"), $value);
    }

    public function scopeByUserAuth($builder)
    {
        $inventarios_id = Inventario::ByUserAuth()->pluck('id');
        $builder->whereIn('inventario_id', $inventarios_id);
    }
    public function scopeWhereByItemName($builder, $item_name)
    {
        $keys_query = DB::connection('sqlsrv_siga')->table('CATALOGO_BIEN_SERV_ORIGINAL')->selectRaw("CONCAT(TIPO_BIEN,'-',GRUPO_BIEN,'-',CLASE_BIEN,'-',FAMILIA_BIEN,'-',ITEM_BIEN) AS keys")
            ->where('NOMBRE_ITEM', 'like', "$item_name");

        $keys_concat = $keys_query->pluck('keys');

        if (count($keys_concat) > 1000) {
            $keys_saldo = DB::table('alm_saldos')->selectRaw("CONCAT(TIPO_BIEN,'-',GRUPO_BIEN,'-',CLASE_BIEN,'-',FAMILIA_BIEN,'-',ITEM_BIEN) AS keys")
                ->groupByRaw("TIPO_BIEN,GRUPO_BIEN,CLASE_BIEN,FAMILIA_BIEN,ITEM_BIEN")->pluck('keys');
            if (count($keys_saldo) > 1000) {
                $keys_saldo_parts = array_chunk($keys_saldo->toArray(), 10);
                $keys_concat = [];
                foreach ($keys_saldo_parts as $key => $part) {
                    $temp_keys =  $keys_query->whereIn(DB::raw("CONCAT(TIPO_BIEN,'-',GRUPO_BIEN,'-',CLASE_BIEN,'-',FAMILIA_BIEN,'-',ITEM_BIEN)"), $part)
                        ->pluck('keys');
                    array_push($keys_concat, ...$temp_keys);
                }
            } else {
                $keys_concat = $keys_query->whereIn(DB::raw("CONCAT(TIPO_BIEN,'-',GRUPO_BIEN,'-',CLASE_BIEN,'-',FAMILIA_BIEN,'-',ITEM_BIEN)"), $keys_saldo)->pluck('keys');
            }
        }

        $builder->whereIn(DB::raw("CONCAT(TIPO_BIEN,'-',GRUPO_BIEN,'-',CLASE_BIEN,'-',FAMILIA_BIEN,'-',ITEM_BIEN)"), $keys_concat);
        return $builder;
    }
    public function scopeWhereCentroCostoId($builder, $id)
    {
        $keys_inv = DB::table('alm_almacenes AS alm')
            ->join('alm_inventarios AS inv', 'alm.id', 'inv.almacen_id')
            ->where('alm.centro_costo_id', $id)
            ->pluck('inv.id');
        return $builder->whereIn('inventario_id', $keys_inv);
    }
    public function scopeHaveStock($builder)
    {
        return $builder->where('cantidad', '>', 0);
    }

    /**
     * INCOME ITEM OR BIEN
     *
     * @param int $inventario_id
     * @param  SIGAPK  $sigaPK
     * @param  float  $cantidad
     * @param  mixed  $precio
     * @return Saldo
     */
    public static function IncomeItem($inventario_id, SIGAPK $sigaPK, float $cantidad, $precio = null)
    {
        if ($cantidad == 0) return null;
        $saldoQuery = Saldo::where([
            ['inventario_id', '=', $inventario_id],
            ['TIPO_BIEN', '=', $sigaPK->TIPO_BIEN],
            ['GRUPO_BIEN', '=', $sigaPK->GRUPO_BIEN],
            ['CLASE_BIEN', '=', $sigaPK->CLASE_BIEN],
            ['FAMILIA_BIEN', '=', $sigaPK->FAMILIA_BIEN],
            ['ITEM_BIEN', '=', $sigaPK->ITEM_BIEN]
        ]);
        $saldo = null;
        if (!$saldoQuery->first()) {
            $saldo = new Saldo;
            $saldo->inventario_id      = $inventario_id;
            $saldo->TIPO_BIEN          = $sigaPK->TIPO_BIEN;
            $saldo->GRUPO_BIEN         = $sigaPK->GRUPO_BIEN;
            $saldo->CLASE_BIEN         = $sigaPK->CLASE_BIEN;
            $saldo->FAMILIA_BIEN       = $sigaPK->FAMILIA_BIEN;
            $saldo->ITEM_BIEN          = $sigaPK->ITEM_BIEN;
            $saldo->cantidad           = $cantidad;
            $saldo->precio             = $precio;
            $saldo->total              = ($saldo->cantidad) * ($precio ?? $saldo->precio);
            $saldo->save();
        } else {
            $saldo = $saldoQuery->lockForUpdate()->first();
            $saldo->cantidad           +=  $cantidad;
            $saldo->precio             = $precio ?? $saldo->precio;
            $saldo->total              = ($saldo->cantidad) * ($precio ?? $saldo->precio);
            $saldo->save();
        }
        return $saldo;
    }

    /**
     * OUTCOME ITEM OR BIEN
     *
     * @param  int $inventario_id
     * @param  SIGAPK  $sigaPK
     * @param  float  $cantidad
     * @param  float  $precio
     * @return Saldo
     */
    public static function OutcomeItem(int $inventario_id, SIGAPK $sigaPK, float $cantidad, $precio = null)
    {
        if ($cantidad == 0) return null;
        $saldo = Saldo::where([
            ['inventario_id', '=', $inventario_id],
            ['TIPO_BIEN', '=', $sigaPK->TIPO_BIEN],
            ['GRUPO_BIEN', '=', $sigaPK->GRUPO_BIEN],
            ['CLASE_BIEN', '=', $sigaPK->CLASE_BIEN],
            ['FAMILIA_BIEN', '=', $sigaPK->FAMILIA_BIEN],
            ['ITEM_BIEN', '=', $sigaPK->ITEM_BIEN]
        ])->lockForUpdate()->first();

        if ($saldo == null) throw new \Exception("ERROR AL DESCONTAR EN SALDO");
        if ($saldo->cantidad < $cantidad) throw new \Exception("SALDO INSUFICIENTE");

        //UPDATE CABECERA
        $saldo->cantidad           = $saldo->cantidad - $cantidad;
        $saldo->precio             = $precio ?? $saldo->precio;
        $saldo->total              = ($saldo->cantidad) * ($precio ?? $saldo->precio);
        $saldo->save();
        return $saldo;
    }

    /**
     * The centro de costo that belong to the almacen.
     */
    public function inventario()
    {
        return $this->belongsTo(Inventario::class);
    }

    public function bien()
    {
        return $this->belongsTo(
            CatalogoBienServicio::class,
            ['TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN'],
            ['TIPO_BIEN', 'GRUPO_BIEN', 'CLASE_BIEN', 'FAMILIA_BIEN', 'ITEM_BIEN']
        );
    }
}
