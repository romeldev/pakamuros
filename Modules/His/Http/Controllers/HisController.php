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
use Modules\His\Http\Resources\DetalleHisResource;
use Modules\His\Http\Resources\HisResource;

class HisController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {   
        $turno = $request->Turno == 'M' ? 'MAÑANA' : 'TARDE';
        $IdServicio = $request->IdServicio;
        $IdMedico = $request->IdMedico;

        $fechaInicio = Carbon::create($request->FechaInicio);
        $fechaFin = Carbon::create($request->FechaFin);

        $his = HisAtencion::with([/*'Paciente:IdPaciente,ApellidoPaterno,ApellidoMaterno,PrimerNombre,NroDocumento',*/
                                    'usuarioCrea'
                                    ])
                                ->where('IdServicio', $IdServicio)
                                ->where('IdMedico', $IdMedico)
                                ->whereRaw("CONCAT(CONVERT(VARCHAR, FechaIngreso, 23), ' ', HoraIngreso) BETWEEN ? And ?", [$fechaInicio->format('Y-m-d H:i'), $fechaFin->format('Y-m-d H:i')])
                                //->get();
                                ->paginate($request->itemsPerPage);

        return HisResource::collection($his);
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
        $incuyeTriaje   = true; //$request->Triaje == 'true' ? true : false;
        
        $turno = $request->Turno == 'M' ? 'MAÑANA' : 'TARDE';
        $IdServicio = $request->IdServicio;
        $IdMedico = $request->IdMedico; // Empleado: 1963

        $fechaInicio = Carbon::create($request->FechaInicio);
        $fechaFin = Carbon::create($request->FechaFin);

        $atenciones = Atencion::where('Atenciones.IdServicioIngreso', $IdServicio)
            ->whereNotIn('Atenciones.IdAtencion', function ($query) {
                $query->select('IdAtencion')
                    ->from('HisAtenciones');
            })
            ->where('Atenciones.idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->whereNotNull('Atenciones.FechaEgreso')
            ->where('Atenciones.IdMedicoIngreso', $IdMedico)
            ->whereRaw("CONCAT(CONVERT(VARCHAR, Atenciones.FechaIngreso, 23), ' ', Atenciones.HoraIngreso) BETWEEN ? And ?", [$fechaInicio->format('Y-m-d H:i'), $fechaFin->format('Y-m-d H:i')])
            ->with([
                'Paciente.DistritoProcedencia.Provincia.Departamento',
                'Paciente.Etnia',
                'AtencionDiagnosticos.Diagnostico',
                'AtencionDiagnosticos.HisLab',
                'AtencionDiagnosticos.HisLab2',
                'AtencionDiagnosticos.HisLab3',
                'AtencionDiagnosticos.SubClasificacionDx',

                'Procedimientos',
                'Procedimientos.HisLab',
                'Procedimientos.HisLab2',
                'Procedimientos.HisLab3'
            ])->get();

        //dd($atenciones);

        return AtencionHisResource::collection($atenciones);
    }

    public function atencion(Request $request){

        $atencion = Atencion::where('IdAtencion',$request->idAtencion)
            ->with([
                'Paciente.DistritoProcedencia.Provincia.Departamento',
                'Paciente.Etnia',
                'AtencionDiagnosticos.Diagnostico',
                'AtencionDiagnosticos.HisLab',
                'AtencionDiagnosticos.HisLab2',
                'AtencionDiagnosticos.HisLab3',
                'AtencionDiagnosticos.SubClasificacionDx',

                'Procedimientos',
                'Procedimientos.HisLab',
                'Procedimientos.HisLab2',
                'Procedimientos.HisLab3',
            ])->first();

        return new AtencionHisResource($atencion);
    }

    public function hisAtencion(Request $request){

        $his = HisAtencion::where('IdAtencion', $request->IdAtencion)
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
            ])->first();
        return new DetalleHisResource($his);
    }

    public function delete(Request $request){

        DB::connection('sigh')->beginTransaction();
        try{
            HisAtencion::where('IdAtencion',$request->IdAtencion)->delete();
            DB::connection('sigh')->commit();
            return ['message' => True];
        }catch(\Exception $e){
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function reporteHis(Request $request)
    {   

        $incuyeTriaje   = $request->Triaje == 'true' ? true : false;
        

        $turno = $request->Turno == 'M' ? 'MAÑANA' : 'TARDE';
        $IdServicio = $request->IdServicio;
        $IdMedico = $request->IdMedico; // Empleado: 1963

        $fechaInicio = Carbon::create($request->FechaInicio);
        $fechaFin = Carbon::create($request->FechaFin);

        $params = Parametro::where('Tipo', 'DATOS_GENERALES')->get();

        $servicio = Servicio::find($IdServicio);

        $medico = Medico::find($IdMedico);
        //dd($fechaFin->format('Y-m-d H:i'));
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

        $hisAtenciones = $query->get();
        //dd($his);
        //$view = view('consultaexterna::reports.his.index', compact('atenciones', 'params', 'servicio', 'medico', 'turno', 'fechaInicio', 'fechaFin', 'incluyeCpt','incuyeOm','incuyeTriaje'));
        $view = view('his::reports.his.index', compact('hisAtenciones', 'params', 'servicio', 'medico', 'turno', 'fechaInicio', 'fechaFin','incuyeTriaje'));
         

        $pdf = mpdfclass(['margin_top' => 5, 'margin_bottom' => 5], false);
        $pdf->loadHTML($view);
        return $pdf->stream("HIS.pdf");
        return $view;
    }
}
