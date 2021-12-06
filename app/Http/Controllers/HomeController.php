<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth')->except('welcome');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }
    /**
     * Show the application welcome.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function welcome()
    {
        return view('welcome');
    }
    public function activity(Request $request)
    {
        $data = Auditoria::selectRaw("Auditorias.*")
            ->where('IdEmpleado', Auth()->user()->IdEmpleado)
            ->where('Accion', '!=', 'WATCH-LOG')
            //->whereRaw("Auditorias.FechaCreacion >= DATEADD(DAY, -3, GETDATE())")
            ->orderBy('Auditorias.IdAuditoria', 'DESC')
            ->paginate($request->per_page);
        $data->append('color');

        tap($data)->transform(function ($item) {
            $tempItem = $item->toArray();
            $detalle = $item->detalle;
            if ($item->Tabla == 'Examenes' || $item->Tabla == 'OrdenesLaboratorio' || $item->Tabla == 'Pruebas') {
                $tempItem['Detalle'] = '';
            }
            $tempItem['FechaCreacion'] = $item->fecha_creacion_text;
            return $tempItem;
        });


        Auditoria::Registrar(Auth()->user()->IdEmpleado, 'Empleados', 'WATCH-LOG', Auth()->user()->IdEmpleado,"PAGINA $request->page");

        return compact('data');
    }
}
