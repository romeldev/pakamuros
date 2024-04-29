<?php

namespace Modules\His\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\EstadoAtencion;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\His\Http\Resources\AtencionHisResource;
use Modules\His\Models\HisAtencion;
use App\SIGH\Models\Common\Parametro;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Common\Medico;

class HisController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('his::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('his::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('his::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('his::edit');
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

    public function registrar(Request $request){
        $data = $request->all();
        //dd($data);
        DB::connection('sigh')->beginTransaction();
        try{
            foreach ($data as $data) {
                (new HisAtencion())->saveHis($data);
            }
            DB::connection('sigh')->commit();
            return ['message' => True];
        }catch(\Exception $e){
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
        

    }

    public function reportePdf(){

    }

    public function hisConfig(Request $request)
    {   
        //dd($request->IdServicio);
        $incluyeCpt     = $request->Procedimientos == 'true' ? true : false;
        $incuyeOm       = $request->Ordenes == 'true' ? true : false;
        $incuyeTriaje   = true; //$request->Triaje == 'true' ? true : false;
        

        $turno = $request->Turno == 'M' ? 'MAÑANA' : 'TARDE';
        $IdServicio = $request->IdServicio;
        $IdMedico = $request->IdMedico; // Empleado: 1963

        $fechaInicio = Carbon::create($request->FechaInicio);
        $fechaFin = Carbon::create($request->FechaFin);

        //$params = Parametro::where('Tipo', 'DATOS_GENERALES')->get();

        //$servicio = Servicio::find($IdServicio);

        //$medico = Medico::find($IdMedico);

        $query = Atencion::where('IdServicioIngreso', $IdServicio)
            ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->whereNotNull('FechaEgreso')
            ->where('IdMedicoIngreso', $IdMedico)
            ->whereRaw("CONCAT(CONVERT(VARCHAR, FechaIngreso, 23), ' ', HoraIngreso) BETWEEN ? And ?", [$fechaInicio->format('Y-m-d H:i'), $fechaFin->format('Y-m-d H:i')])
            ->with([
                'Paciente.DistritoProcedencia.Provincia.Departamento',
                'Paciente.Etnia',
                'AtencionDiagnosticos.Diagnostico',
                'AtencionDiagnosticos.HisLab',
                'AtencionDiagnosticos.HisLab2',
                'AtencionDiagnosticos.HisLab3',
                'AtencionDiagnosticos.SubClasificacionDx',
            ])
            ->when($incuyeOm == true, function($q){
                $q->with('RecetasDetallesServ.Item');
            })
            ->when($incluyeCpt == true, function($q){
                $q->with(['Procedimientos',
                            'Procedimientos.HisLab',
                            'Procedimientos.HisLab2',
                            'Procedimientos.HisLab3',
                            ]);
            });

        $atenciones = $query->get();


        return AtencionHisResource::collection($atenciones);
    }

    public function reporteHis(Request $request)
    {   
        //dd("xxxx");
        $incuyeTriaje   = $request->Triaje == 'true' ? true : false;
        

        $turno = $request->Turno == 'M' ? 'MAÑANA' : 'TARDE';
        $IdServicio = $request->IdServicio;
        $IdMedico = $request->IdMedico; // Empleado: 1963

        $fechaInicio = Carbon::create($request->FechaInicio);
        $fechaFin = Carbon::create($request->FechaFin);

        $params = Parametro::where('Tipo', 'DATOS_GENERALES')->get();

        $servicio = Servicio::find($IdServicio);

        $medico = Medico::find($IdMedico);

        $query = HisAtencion::where('IdServicio', $IdServicio)
            ->where('IdMedico', $IdMedico)
            ->whereRaw("CONCAT(CONVERT(VARCHAR, FechaIngreso, 23), ' ', HoraIngreso) BETWEEN ? And ?", [$fechaInicio->format('Y-m-d H:i'), $fechaFin->format('Y-m-d H:i')])
            ->with([
                'DistritoProcedencia.Provincia.Departamento',
                'Etnia',
                'Diagnosticos',
                'Procedimientos',
                'Diagnosticos.HisLab',
                'Diagnosticos.HisLab2',
                'Diagnosticos.HisLab3',
                'Procedimientos.HisLab',
                'Procedimientos.HisLab2',
                'Procedimientos.HisLab3'
            ]);

        $his = $query->get();
        //$view = view('consultaexterna::reports.his.index', compact('atenciones', 'params', 'servicio', 'medico', 'turno', 'fechaInicio', 'fechaFin', 'incluyeCpt','incuyeOm','incuyeTriaje'));
        $view = view('consultaexterna::reports.his.index', compact('his', 'params', 'servicio', 'medico', 'turno', 'fechaInicio', 'fechaFin','incuyeTriaje'));
        /*  

        $pdf = mpdfclass(['margin_top' => 5, 'margin_bottom' => 5], false);
        $pdf->loadHTML($view);
        return $pdf->stream("HIS.pdf");*/
        return $view;
    }
}
