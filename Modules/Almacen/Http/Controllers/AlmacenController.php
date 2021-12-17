<?php

namespace Modules\Almacen\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use Modules\Almacen\Models\Almacen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Almacen\Models\CentroCosto;

class AlmacenController extends Controller
{
    const nElementosPagina = 10;
    public function records(Request $request)
    {
        $per_page = $request->per_page ?? self::nElementosPagina;
        $records = $this->getRecords($request->search);
        return ['status' => 200, 'resultado' => $records->paginate($per_page)];
    }
    public function formMeans()
    {
        $centro_costo =  CentroCosto::where('estado', '=', true)->orderBy('nombre')
            ->get();
        return compact('centro_costo');
    }
    public function store(Request $request)
    {
        $centro_costo_id = $request->centro_costo_id;
        Validator::extend('uniquenameforubication', function ($attribute, $value, $parameters, $validator) use ($centro_costo_id) {
            $count = DB::table('alm_almacenes')->where('nombre', $value)
                ->where('centro_costo_id', $centro_costo_id)
                ->count();
            return $count === 0;
        });
        $rules = [
            'centro_costo_id'  => ['required'],
            'nombre'  => ['required', 'string', 'max:255', 'uniquenameforubication:nombre,centro_costo_id']
        ];
        $messages = [
            'nombre.uniquenameforubication' => 'El centro de costo ya tiene registrada esta ubicación',
            'centro_costo_id.required'         => 'El campo centro de costo es requerido'
        ];
        $this->validate($request, $rules, $messages, []);
        try {
            $maxId =  Almacen::max('id');
            $request->request->remove('id');
            $request->merge([
                'id'        => (int) $maxId + 1,
                'fecha_reg' => date("d-m-Y H:i:s"),
                'fecha_act' => date("d-m-Y H:i:s"),
            ]);
            DB::unprepared('SET IDENTITY_INSERT alm_almacenes ON');
            $almacen = Almacen::create($request->all());
            $almacen->responsables()->attach($request['responsables_id']);
            DB::unprepared('SET IDENTITY_INSERT alm_almacenes OFF');
        } catch (\Throwable $th) {
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        Auditoria::Registrar(Auth::user()->IdEmpleado, $almacen->getTable(), 'Registrar', $almacen->id);
        return ['status' => 200, 'message' => 'Creado con exito'];
    }
    public function update(Request $request)
    {
        $centro_costo_id = $request->centro_costo_id;
        $id              = $request->id;
        Validator::extend('uniquenameforubication', function ($attribute, $value, $parameters, $validator) use ($centro_costo_id, $id) {
            $count = DB::table('alm_almacenes')->where('nombre', $value)
                ->where('centro_costo_id', $centro_costo_id)
                ->where('id', '!=', $id)
                ->count();
            return $count === 0;
        });
        $rules = [
            'centro_costo_id'  => ['required'],
            'nombre'  => ['required', 'string', 'max:255', 'uniquenameforubication:nombre,centro_costo_id']
        ];
        $messages = [
            'nombre.uniquenameforubication' => 'Este almacen ya fue registrado en este centro de costo',
            'centro_costo_id.required'         => 'El campo centro de costo es requerido'
        ];
        $this->validate($request, $rules, $messages, []);
        try {
            $maxId =  Almacen::max('id');
            $request->request->remove('id');
            $request->merge([
                'id'        => (int) $maxId + 1,
                'fecha_reg' => date("d-m-Y H:i:s"),
                'fecha_act' => date("d-m-Y H:i:s"),
            ]);
            $almacen = Almacen::find($id);
            $almacen->centro_costo_id = $request['centro_costo_id'];
            $almacen->nombre          = $request['nombre'];
            $almacen->responsables()->sync($request['responsables_id']);
        } catch (\Throwable $th) {
            return ['status' => 500, 'message' => $th->getMessage()];
        }
        Auditoria::Registrar(Auth::user()->IdEmpleado, $almacen->getTable(), 'Actualizar', $almacen->id);
        return ['status' => 200, 'message' => 'Operación realizada con exito'];
    }
    private function getRecords($request)
    {
        $records = Almacen::select('alm_almacenes.*')
            ->with(['responsables' => function ($query) {
                $query->select('IdEmpleado', 'DNI', DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' '+ Nombres AS nombre"));
            }])
            ->orderByRaw("alm_almacenes.nombre DESC");
        if (isset($request['tipo'])) {
            if (strlen($request['param']) > 0) {
                $records = $records->where($request['tipo'], '=', $request['param']);
            }
        }
        return $records;
    }
}
