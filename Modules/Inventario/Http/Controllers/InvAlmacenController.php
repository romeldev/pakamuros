<?php

namespace Modules\Inventario\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Inventario\InvAlmacen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class InvAlmacenController extends Controller
{
    const nElementosPagina = 10;
    public function records(Request $request)
    {
        $per_page = $request->per_page ?? self::nElementosPagina;
        $records = $this->getRecords($request->search);
        return ['status' => 200, 'resultado' => $records->paginate($per_page)];
    }
    public function store(Request $request)
    {
        $id_centro_costo = $request->id_centro_costo;
        Validator::extend('uniquenameforubication', function ($attribute, $value, $parameters, $validator) use ($id_centro_costo) {
            $count = DB::table('inv_almacenes')->where('nombre', $value)
                ->where('id_centro_costo', $id_centro_costo)
                ->count();
            return $count === 0;
        });
        $rules = [
            'id_centro_costo'  => ['required'],
            'nombre'  => ['required', 'string', 'max:255', 'uniquenameforubication:nombre,id_centro_costo']
        ];
        $messages = [
            'nombre.uniquenameforubication' => 'El centro de costo ya tiene registrada esta ubicación',
            'id_centro_costo.required'         => 'El campo centro de costo es requerido'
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
            $almacen = InvAlmacen::create($request->all());
            $almacen->responsables()->attach($request['id_responsables']);
            DB::unprepared('SET IDENTITY_INSERT inv_almacenes OFF');
        } catch (\Throwable $th) {
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        return ['status' => 200, 'message' => 'Creado con exito'];
    }
    public function update(Request $request)
    {
        $id_centro_costo = $request->id_centro_costo;
        $id              = $request->id;
        Validator::extend('uniquenameforubication', function ($attribute, $value, $parameters, $validator) use ($id_centro_costo, $id) {
            $count = DB::table('inv_almacenes')->where('nombre', $value)
                ->where('id_centro_costo', $id_centro_costo)
                ->where('id', '!=', $id)
                ->count();
            return $count === 0;
        });
        $rules = [
            'id_centro_costo'  => ['required'],
            'nombre'  => ['required', 'string', 'max:255', 'uniquenameforubication:nombre,id_centro_costo']
        ];
        $messages = [
            'nombre.uniquenameforubication' => 'Este almacen ya fue registrado en este centro de costo',
            'id_centro_costo.required'         => 'El campo centro de costo es requerido'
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
            $almacen = InvAlmacen::find($id);
            $almacen->id_centro_costo = $request['id_centro_costo'];
            $almacen->nombre          = $request['nombre'];
            $almacen->responsables()->sync($request['id_responsables']);
        } catch (\Throwable $th) {
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        return ['status' => 200, 'message' => 'Operación realizada con exito'];
    }
    private function getRecords($request)
    {
        $records = InvAlmacen::select('inv_almacenes.*', 'ui.nombre as centro_costo')
            ->with(['responsables' => function ($query) {
                $query->select('IdEmpleado', 'DNI', DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' '+ Nombres AS nombre"));
            }])
            ->join('inv_centros_costo AS ui', 'inv_almacenes.id_centro_costo', 'ui.id')
            ->orderByRaw("inv_almacenes.nombre DESC");
        if (isset($request['tipo'])) {
            if (strlen($request['param']) > 0) {
                $records = $records->where($request['tipo'], '=', $request['param']);
            }
        }
        return $records;
    }
}
