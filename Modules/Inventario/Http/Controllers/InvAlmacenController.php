<?php

namespace Modules\Inventario\Http\Controllers\Inventario;

use App\Http\Controllers\Controller;
use App\Models\Inventario\InvAlmacen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class InvAlmacenController extends Controller
{
    const nElementosPagina = 10;
    public function index(Request $request)
    {
        $pageSize = $request->pagesize ?? self::nElementosPagina;
        $search = (object) $request->search;
        $tipo = $search->tipo;
        $param = $search->param;
        $whereRaw = "1 = 1";

        if (strlen($param) > 0) {
            $whereRaw = " $tipo = '$param'";
        }

        $data = InvAlmacen::select('inv_almacenes.*', 'ui.nombre as ubicacion')
            ->join('inv_ubicaciones AS ui', 'inv_almacenes.id_ubicacion', 'ui.id')
            ->whereRaw($whereRaw)
            ->orderByRaw("inv_almacenes.nombre DESC")
            ->paginate($pageSize);
        return ['status' => 200, 'resultado' => $data];
    }
    public function store(Request $request)
    {
        $id_ubicacion = $request->id_ubicacion;
        Validator::extend('uniquenameforubication', function ($attribute, $value, $parameters, $validator) use ($id_ubicacion) {
            $count = DB::table('inv_almacenes')->where('nombre', $value)
                ->where('id_ubicacion', $id_ubicacion)
                ->count();
            return $count === 0;
        });
        $rules = [
            'id_ubicacion'  => ['required'],
            'nombre'  => ['required', 'string', 'max:255', 'uniquenameforubication:nombre,id_ubicacion']
        ];
        $messages = [
            'nombre.uniquenameforubication' => 'Este almacen ya fue registrado en esta ubicación',
            'id_ubicacion.required'         => 'El campo ubicación es requerido'
        ];
        $this->validate($request, $rules, $messages, []);
        try {
            $maxId =  InvAlmacen::max('id');
            $request->request->remove('id');
            $request->merge([
                'id'        => (int) $maxId + 1,
                'fecha_reg' => date("d-m-Y H:i:s"),
                'fecha_act' => date("d-m-Y H:i:s"),
            ]);
            DB::unprepared('SET IDENTITY_INSERT inv_almacenes ON');
            InvAlmacen::create($request->all());
            DB::unprepared('SET IDENTITY_INSERT inv_almacenes OFF');
        } catch (\Throwable $th) {
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        return ['status' => 200, 'message' => 'Creado con exito'];
    }
}
