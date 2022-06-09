<?php

namespace Modules\Almacen\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Almacen\Models\SIGA\CatalogoBienServicio;
use Modules\Almacen\Models\SIGA\CentroCosto;
use Modules\Almacen\Models\SIGA\ClaseBien;
use Modules\Almacen\Models\SIGA\FamiliaBien;
use Modules\Almacen\Models\SIGA\GrupoBien;
use Modules\Almacen\Models\SIGA\KardexAlmacen;
use Modules\Almacen\Models\SIGA\KardexInventario;
use Modules\Almacen\Models\SIGA\MovimientoAlmacen;

class CatalogoSIGAController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return (CatalogoBienServicio::take(10)->get())->toJson();
    }
    public function grupos()
    {
        $grupos = GrupoBien::Ordered()->get()->transform(function ($grupo) {
            return [
                'value' => $grupo->grupo_bien,
                'text'  => "$grupo->grupo_bien-$grupo->nombre_grupo"
            ];
        });
        return compact('grupos');
    }
    public function clases(String $grupo_bien)
    {
        $clases = ClaseBien::Ordered()->where('grupo_bien', $grupo_bien)->get()->transform(function ($item) {
            return [
                'value' => $item->clase_bien,
                'text'  => "$item->clase_bien-$item->nombre_clase"
            ];
        });
        return compact('clases');
    }
    public function familias(String $grupo_bien, String $clase_bien)
    {
        $familias = FamiliaBien::Ordered()->where([['grupo_bien', $grupo_bien], ['clase_bien', $clase_bien]])->get()->transform(function ($item) {
            return [
                'value' => $item->familia_bien,
                'text'  => "$item->familia_bien-$item->nombre_fam"
            ];
        });
        return compact('familias');
    }
    public function items(String $grupo, String $clase, String $familia)
    {
        $items = CatalogoBienServicio::Ordered()->where([
            ['GRUPO_BIEN', $grupo],
            ['CLASE_BIEN', $clase],
            ['FAMILIA_BIEN', $familia],
        ])->get()->transform(function ($item) {
            return [
                'value' => $item->ITEM_BIEN,
                'text'  => $item->NOMBRE_ITEM
            ];
        });
        return compact('items');
    }
    public function buscarItem(String $grupo, String $clase, String $familia, String $item_bien)
    {

        $item = CatalogoBienServicio::find([
            'B',
            $grupo,
            $clase,
            $familia,
            $item_bien
        ]);
        $item = $item ?? (object)[];
        return compact('item');
    }
    public function records(Request $request)
    {
        $records = $this->getRecords($request->all());
        return $records->paginate($request->per_page);
    }
    public function getRecords($request)
    {
        unset($request['per_page']);
        unset($request['page']);
        unset($request['current_page']);
        unset($request['last_page']);
        $model = CatalogoBienServicio::OrderBy('NOMBRE_ITEM', 'ASC');
        foreach ($request as $key => $value) {
            if ($value != null) {
                if ($key == 'NOMBRE_ITEM') {
                    $model->where($key, 'like', "$value");
                } else {
                    if ($key == 'CODIGO_ITEM') {
                        $model->where(DB::raw("CONCAT(GRUPO_BIEN,CLASE_BIEN,FAMILIA_BIEN,ITEM_BIEN)"), $value);
                    } else {
                        $model->where($key, $value);
                    }
                }
            }
        }
        return $model;
    }
    public function test()
    {
        $mov = MovimientoAlmacen::with('almacen')->take(2)->get()->toArray();
        $kard = KardexAlmacen::with('almacen', 'bien')->take(2)->get()->toArray();
        $kard_invt = KardexInventario::take(2)->get()->toArray();
        $kard_invt = KardexInventario::take(2)->get()->toArray();
        $centro = CentroCosto::WhereIsNotChild()->take(5)->get()->toArray();
        dd($mov, $kard, $kard_invt, $centro);
    }
}
