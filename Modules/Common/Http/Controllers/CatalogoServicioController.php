<?php

namespace Modules\Common\Http\Controllers;

use App\SIGH\Models\Facturacion\CatalogoServicio;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\CatalogoServicioRequest;
use Modules\Common\Http\Resources\CatalogoServicioResource;
use Modules\Common\Http\Requests\AutorizaCatalogoServicioRequest;
use Modules\Common\Models\AutorizaCatalogoServicio;
use App\SIGH\Models\Common\Parametro;
use Illuminate\Support\Facades\Hash;
use App\User;

class CatalogoServicioController extends Controller
{
    public function index(Request $request)
    {
        $data = CatalogoServicio::query()
            ->with(['Precios', 'PuntosCarga', 'SubGrupo'])
            ->when($request->Codigo, function($q, $value){
                $q->where("Codigo", "like", "%{$value}%");
            })
            ->when($request->Descripcion, function($q, $value){
                $q->where("Nombre", "like", "%{$value}%");
            })
            ->when($request->IdTipoFinanciamiento, function($q, $value){
                $q->whereHas('Precios', function($q) use ($value){
                    $q->where('IdTipoFinanciamiento', $value);
                });
            })
            ->when($request->TieneFinanciamiento==='1', function($q){
                $q->has('Precios');
            })
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage?? 10);

        return CatalogoServicioResource::collection($data);
    }

    public function store(CatalogoServicioRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $catalogoServicio = (new CatalogoServicio())->saveData($request);
            // return new CatalogoServicioResource($catalogoServicio);

            //Crea registro de autorización
            $autoriza = new AutorizaCatalogoServicio();
            $autoriza->IdUsuario = auth()->id(); // Id del usuario que realiza el cambio
            $autoriza->IdUsuarioAutoriza = $request->IdUserAutoriza; // Id del usuario que autoriza el cambio
            $autoriza->IdCatalogoServicio = $catalogoServicio->IdProducto;
            $autoriza->action = $request->action;
            $autoriza->Comentario = $request->Comentario;
            $autoriza->Detalle = json_encode($catalogoServicio->getOriginal());

            $autoriza->save();

            DB::connection('sigh')->commit();
            return new CatalogoServicioResource($catalogoServicio);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(CatalogoServicioRequest $request, CatalogoServicio $catalogoServicio)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $catalogoServicio->saveData($request);
            // return new CatalogoServicioResource($catalogoServicio);

            //Crea registro de autorización
            $autoriza = new AutorizaCatalogoServicio();
            $autoriza->IdUsuario = auth()->id(); // Id del usuario que realiza el cambio
            $autoriza->IdUsuarioAutoriza = $request->IdUserAutoriza; // Id del usuario que autoriza el cambio
            $autoriza->IdCatalogoServicio = $request->IdCatalogoServicio;
            $autoriza->action = $request->action;
            $autoriza->Comentario = $request->Comentario;
            $autoriza->Detalle = json_encode($catalogoServicio->getOriginal());

            $autoriza->save();
            DB::connection('sigh')->commit();
            return new CatalogoServicioResource($catalogoServicio);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(CatalogoServicio $catalogoServicio)
    {
        return new CatalogoServicioResource($catalogoServicio);
    }

    public function destroy(CatalogoServicio $catalogoServicio, CatalogoServicioRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $catalogoServicio->deleteData();
            // return response()->json(['deleted' => $deleted]);
            
            //Crea registro de autorización
            $autoriza = new AutorizaCatalogoServicio();
            $autoriza->IdUsuario = auth()->id(); // Id del usuario que realiza el cambio
            $autoriza->IdUsuarioAutoriza = $request->IdUserAutoriza; // Id del usuario que autoriza el cambio
            $autoriza->IdCatalogoServicio = $request->IdCatalogoServicio;
            $autoriza->action = $request->action;
            $autoriza->Comentario = $request->Comentario;
            $autoriza->Detalle = json_encode($catalogoServicio->getOriginal());

            $autoriza->save();
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function validarUsuario(AutorizaCatalogoServicioRequest $request)
    {
        // Obtener el parametro AutorizaCatalogoServicio
        $parametro = Parametro::where('Codigo', 'AutorizaCatalogoServicio')->first();
        $dni = $parametro ? $parametro->ValorTexto : null;

        $user = User::where('DNI', $dni)->where('esActivo', 1)->first();

        if (!$user || !Hash::check($request->Password, $user->password)) {
            return response()->json([
                'message' => 'Credenciales inválidas'
            ], 401);
        }
        return response()->json([
            'message' => 'Autorización correcta'
        ], 200);
    }

    public function getInformacionUserAutoriza()
    {
        // Valorparametro AutorizaCatalogoServicio
        $parametro = Parametro::where('Codigo', 'AutorizaCatalogoServicio')->first();
        $dni = $parametro ? $parametro->ValorTexto : null;

        //si falla la busqueda retornar retornar datos de usuario como null
        $usuario = User::where('DNI', $dni)->first();
        $usuarioData = [
            'ApellidoPaterno' => $usuario ? $usuario->ApellidoPaterno : null,
            'ApellidoMaterno' => $usuario ? $usuario->ApellidoMaterno : null,
            'Nombres' => $usuario ? $usuario->Nombres : null,
            'IdUserAutoriza' => $usuario ? $usuario->IdEmpleado : null,
        ];

         return response()->json([
            'data' => $usuarioData
        ]);
    }
}
