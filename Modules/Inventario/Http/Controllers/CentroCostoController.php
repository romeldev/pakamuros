<?php

namespace Modules\Inventario\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Inventario\Models\CentroCosto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CentroCostoController extends Controller
{
    public function index()
    {
    }
    public function listSelect()
    {
        $data =  CentroCosto::where('estado', '=', true)->orderBy('nombre')
            ->get();
        return $data;
    }
    public function store(Request $request)
    {
        $rules = [
            'nombre'  => ['required', 'string', 'max:255', 'unique:inv_centros_costo,nombre']
        ];
        $this->validate($request, $rules, ['nombre.unique' => 'Esta ubicación ya fue registrada'], []);
        try {
            $maxId =  CentroCosto::max('id');
            $request->request->remove('id');
            $request->merge([
                'id' => (int) $maxId + 1
            ]);
            DB::unprepared('SET IDENTITY_INSERT inv_centros_costo ON');
            CentroCosto::create($request->all());
            DB::unprepared('SET IDENTITY_INSERT inv_centros_costo OFF');
        } catch (\Throwable $th) {
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        return ['status' => 200, 'message' => 'Creado con exito'];
    }
}
