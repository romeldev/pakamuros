<?php

namespace App\Http\Controllers\Inventario;

use App\Http\Controllers\Controller;
use App\Models\Inventario\InvUbicacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvUbicacionController extends Controller
{
    public function index()
    {
    }
    public function listSelect()
    {
        $data =  InvUbicacion::where('estado', '=', true)->get();
        return $data;
    }
    public function store(Request $request)
    {
        try {
            $maxId =  InvUbicacion::max('id');
            $request->request->remove('id');
            $request->merge([
                'id' => (int) $maxId + 1
            ]);
            DB::unprepared('SET IDENTITY_INSERT inv_ubicaciones ON');
            InvUbicacion::create($request->all());
            DB::unprepared('SET IDENTITY_INSERT inv_ubicaciones OFF');
        } catch (\Throwable $th) {
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        return ['status' => 200, 'message' => 'Creado con exito'];
    }
}
