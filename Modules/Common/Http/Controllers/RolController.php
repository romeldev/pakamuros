<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\Seguridad\RolRequest;
use Modules\Common\Http\Resources\Seguridad\RolResource;
use Modules\Common\Http\Resources\Seguridad\RolShowResource;
use Modules\Common\Models\Rol;

class RolController extends Controller
{
    public function index(Request $request)
    {
        $data = Rol::query()
            ->withCount(['BarItems', 'Permisos', 'Reportes'])
            
            ->when($request->BuscarPor=='Nombre' && $request->BuscarTexto, function($q) use($request){
                $q->where('Nombre', 'like', '%'.$request->BuscarTexto.'%');
            })
            ->when($request->Estado === '1', function ($q) {
                $q->where('Estado', true); // Filtrar registros activos
            })
            // ->when($request->Estado === '0', function ($q) {
            //     $q->where('Estado', false); // Filtrar registros inactivos
            // })     
            
            ->orderBy('Estado', 'desc')
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage?? 10);

        return RolResource::collection($data);
    }

    public function store(RolRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $rol = (new Rol())->saveData($request);
            $rol->loadCount(['BarItems', 'Permisos', 'Reportes']);
            // return new RolResource($rol);
            DB::connection('sigh')->commit();
            return new RolResource($rol);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(RolRequest $request, Rol $rol)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $rol->saveData($request);
            $rol->loadCount(['BarItems', 'Permisos', 'Reportes']);
            // return new RolResource($rol);
            DB::connection('sigh')->commit();
            return new RolResource($rol);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Rol $rol)
    {
        $rol->load([
            'BarItems.Grupo',
            'Reportes',
            'Permisos',
        ]);
        return new RolShowResource($rol);
    }

    public function destroy(Rol $rol)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Primero verificamos si el rol está asignado a algún empleado
            if ($rol->empleados()->count() > 0) {
                return response()->json([
                    'error' => 'No se puede eliminar el rol',
                    'message' => 'Este rol está asignado a '.$rol->empleados()->count().' empleado(s).'
                ], 422); // Código 422 para entidad no procesable
            }
    
            $deleted = $rol->deleteData();
            DB::connection('sigh')->commit();
            
            return response()->json([
                'deleted' => $deleted,
                'message' => 'Rol eliminado correctamente'
            ]);
            
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json([
                'error' => 'Error al eliminar el rol',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
