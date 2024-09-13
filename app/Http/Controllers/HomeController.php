<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use App\Models\AuditoriaSGP;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\Paginator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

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
        // return view('welcome');
        return view('auth.login');
    }
    public function activity(Request $request)
    {
        $user_id = Auth()->user()->IdEmpleado;
        $day = Carbon::now()->subDays((int) $request->page - 1);

        $data = Auditoria::selectRaw("Auditorias.*, CAST(FechaCreacion AS date) as fecha")
            ->where('IdEmpleado', $user_id)
            ->where('Accion', '!=', 'WATCH-LOG')
            ->where('Accion', '!=', 'WATCH-LOG-SGP')
            //->union($dataSGP)
            ->orderBy('Auditorias.IdAuditoria', 'DESC')
            ->paginate($request->per_page, 'fecha');

        $data->append('color');

        tap($data)->transform(function ($item) {
            $tempItem = $item->toArray();
            if ($item->Tabla == 'Examenes' || $item->Tabla == 'OrdenesLaboratorio' || $item->Tabla == 'Pruebas' || !$item->show_details) {
                $tempItem['Detalle'] = '';
            }
            $tempItem['FechaCreacion'] = $item->fecha_creacion_text;
            return $tempItem;
        });

        $detalles = json_encode(['page' => $request->page]);
        Auditoria::Registrar($user_id, 'Empleados', 'WATCH-LOG', $user_id, $detalles);

        return compact('data');
    }
    public function activityINSGP(Request $request)
    {
        $user_id = Auth()->user()->IdEmpleado;

        $data = AuditoriaSGP::selectRaw("Auditoria.*, CAST(FechaHora AS date) as fecha")
            ->where('IdEmpleado', $user_id)
            ->orderBy('IdAuditoria', 'DESC')
            ->paginate($request->per_page);


        $data->append('color');

        tap($data)->transform(function ($item) {
            $tempItem = $item->toArray();
            if ($item->Tabla == 'Examenes' || $item->Tabla == 'OrdenesLaboratorio' || $item->Tabla == 'Pruebas') {
            }
            $tempItem['Detalle'] = $item->observaciones;
            $tempItem['FechaCreacion'] = $item->fecha_creacion_text;
            $tempItem['Accion'] = $item->accion_text;
            return $tempItem;
        });

        $detalles = json_encode(['page' => $request->page]);
        Auditoria::Registrar($user_id, 'Empleados', 'WATCH-LOG-SGP', $user_id, $detalles);

        return compact('data');
    }


    public function paginate($items, $perPage = 15, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }
}
