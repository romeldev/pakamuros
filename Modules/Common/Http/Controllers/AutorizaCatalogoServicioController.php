<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Modules\Common\Http\Requests\AutorizaCatalogoServicioRequest;
// use Modules\Common\Http\Resources\AutorizaCatalogoServicioResource;
use Modules\Common\Models\AutorizaCatalogoServicio;

//modelo de paramtro
use App\SIGH\Models\Common\Parametro;

//modelo de usuario
use App\User;

class AutorizaCatalogoServicioController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        // Obtener el parametro AutorizaCatalogoServicio
        $parametro = Parametro::where('Codigo', 'AutorizaCatalogoServicio')->first();
        $dni = $parametro ? $parametro->ValorTexto : null;

        // buscar en modelo de usuario y traer datos ApellidoPaterno, ApellidoMaterno, Nombres
        $usuario = User::where('DNI', $dni)->first();
        //crear un array con los datos del usuario
        $usuarioData = [
            'ApellidoPaterno' => $usuario ? $usuario->ApellidoPaterno : null,
            'ApellidoMaterno' => $usuario ? $usuario->ApellidoMaterno : null,
            'Nombres' => $usuario ? $usuario->Nombres : null,
            'DNI' => $usuario ? $usuario->DNI : null,
        ];

         return response()->json([
            'data' => $usuarioData
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(AutorizaCatalogoServicioRequest $request)
    {
        $idUsuarioAut = $this->validarUsuario($request->Password);
        // validar usuario con el metodo validarUsuario y continuar si es correcto 
        if (!$idUsuarioAut) {
            return response()->json([
                'message' => 'Credenciales inválidas'
            ], 401);
        }
        // si el usuario es correcto, guardar los datos en el modelo AutorizaCatalogoServicio
        // campos que se guardan: IdUsuario, IdUsuarioAutoriza, IdCatalogoServicio, action, Comentario
        //dd($request->all());
        // agregar valosrea a campos y guardar
        
        

        // DB::beginTransaction();
        DB::connection('sigh')->beginTransaction();
        try {
            $autoriza = new AutorizaCatalogoServicio();
            $autoriza->IdUsuario = auth()->id(); // Id del usuario que realiza el cambio
            $autoriza->IdUsuarioAutoriza = $request->idUsuarioAut; // Id del usuario que autoriza el cambio
            $autoriza->IdCatalogoServicio = $request->IdCatalogoServicio;
            $autoriza->action = $request->action;
            $autoriza->Comentario = $request->Comentario;

            $autoriza->save();
            DB::connection('sigh')->commit();
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('common::show');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }

    // private function validarUsuario($password)
    public function validarUsuario(AutorizaCatalogoServicioRequest $request)
    {   
        
        // Obtener el parametro AutorizaCatalogoServicio
        $parametro = Parametro::where('Codigo', 'AutorizaCatalogoServicio')->first();
        $dni = $parametro ? $parametro->ValorTexto : null;

        $user = User::where('DNI', $dni)->first();

        if (!$user || !Hash::check($request->Password, $user->password)) {
            //return false;
            return response()->json([
                'message' => 'Credenciales inválidas'
            ], 401);
        }

        //return $user->IdEmpleado;
        return response()->json([
            'message' => 'Autorización correcta'
        ], 200);
    }
}
