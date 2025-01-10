<?php

namespace Modules\Docencia\Http\Controllers;

use App\SIGH\Models\Common\Paciente;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Docencia\Http\Requests\ConsentimientoRequest;
use Modules\Docencia\Http\Requests\RevocarConsentimientoRequest;
use Modules\Docencia\Http\Resources\ConsentimientoAtencionResource;
use Modules\Docencia\Http\Resources\ConsentimientoResource;
use Modules\Docencia\Http\Resources\RepresentantePacienteResource;
use Modules\Docencia\Models\Consentimiento;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\PacienteVinculo;
use Modules\Emergencia\Http\Resources\PacienteVinculoResource;

class ConsentimientoController extends Controller
{

    public function index(Request $request)
    {   
        $data = Consentimiento::with([
            'Servicio:IdServicio,Nombre',
            'Paciente:IdPaciente,ApellidoPaterno,ApellidoMaterno,PrimerNombre,SegundoNombre,TercerNombre,IdDocIdentidad,NroDocumento,NroHistoriaClinica,FechaNacimiento',
            'Paciente.DocIdentidad',
            'TipoEdad',
            'TipoDocumentoRepresentante',
            'Atencion:IdAtencion,IdCuentaAtencion',
            'UsuarioRegistra:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres',
            'UsuarioRevoca:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres',
            'UsuarioModifica:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres',
        ])
        ->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function($query){
            $query->whereHas('Atencion', function($query){
                $query->where('IdCuentaAtencion', request()->BuscarTexto);
            });
        })
        ->when($request->BuscarPor=='NroDocumento' && $request->BuscarTexto, function($query){
            $query->where('NroDoc', request()->BuscarTexto);
        })
        ->when($request->BuscarPor=='Paciente' && $request->BuscarTexto, function($query){
            $query->whereHas('Paciente', function($query){
                $ApellidosNombres = str_replace(" ", "", request()->BuscarTexto);
                return $query->whereRaw("CONCAT(ApellidoPaterno, ApellidoMaterno, PrimerNombre) like '%$ApellidosNombres%'");
            });
            
        })
        ->when($request->BuscarPor=='NroHistoria' && $request->BuscarTexto, function($query){
            $query->whereHas('Paciente', function($query){
                $query->where('NroHistoriaClinica', request()->BuscarTexto);
            });
        })
        ->when($request->Autorizado, function($query){
            $query->whereIn('Autorizado', request()->Autorizado);
        })
        ->when($request->IdServicio, function($query){
            $query->where('IdServicio', request()->IdServicio);
        })
        ->when($request->IdMedico, function($query){
            $query->whereHas('MedicoRegistra', function($query){
                $query->where('IdMedico', request()->IdMedico);
            });
        })
        ->when($request->FechaInicio, function($query){
            $query->whereDate('Fecha','>=',request()->FechaInicio);
        })
        ->when($request->FechaFin, function($query){
            $query->whereDate('Fecha','<=',request()->FechaFin);
        })
        ->orderBy('Fecha','DESC')
        ->orderBy('Hora','DESC')
        ->paginate($request->itemsPerPage);

        return ConsentimientoResource::collection($data);
    }


    public function create()
    {
        return view('docencia::create');
    }


    public function store(ConsentimientoRequest $request)
    {   
        DB::beginTransaction();
        try {
            $data= (new Consentimiento())->saveData($request);
            Auditoria::Agregar( auth()->id(), Auditoria::AGREGAR, $data->IdConsentimiento, $data->getTable(), deviceName(), $data->makeHidden(['Paciente'])->toArray() );
            DB::commit();
            return new ConsentimientoResource($data);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }
       
    }

    public function show($id)
    {
        return view('docencia::show');
    }


    public function edit($id)
    {
        return view('docencia::edit');
    }


    public function update(Consentimiento $consentimiento, ConsentimientoRequest $request)
    {
        DB::beginTransaction();
        try {
            $data= $consentimiento->saveData($request);
            DB::commit();
            return new ConsentimientoResource($data);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }
    }

    public function destroy(Consentimiento $consentimiento)
    {
        DB::beginTransaction();
        try {
            Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $consentimiento->IdConsentimiento, $consentimiento->getTable(), deviceName(), $consentimiento->toArray() );
            $deleted = $consentimiento->delete();
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function print(Consentimiento $consentimiento){

        $consentimiento->load([
            'Paciente',
            'TipoDocumento',
            'UsuarioRegistra',
            'UsuarioRevoca'
        ]);
        $title = "CONSENTIMIENTO INFORMADO PARA LAS ACTIVIDADES DE DOCENCIA DURANTE LA ATENCIÓN DE SALUD";

        $mpdf = mpdfclass(["margin_top" => 28], false);
        $mpdf->loadHeaderView('pdf.common.header_landscape_v2');
        $mpdf->loadView('docencia::formatos.consentimiento', compact('title','consentimiento'));
        return $mpdf->stream("consentimiento.pdf");

        /*$view = view('docencia::formatos.consentimiento', compact('title', 'consentimiento'))->render();
        
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('page-size', 'A4');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $consentimiento->UsuarioRegistra->ApellidosNombres);
        $pdf->setOption('header-html', view('reports.common.header')->render());
        // $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();*/
    }

    public function buscarPorAtencion(Request $request){

        $data = Consentimiento::with(['Atencion'])
                            ->whereHas('Atencion', function($query){
                                $query->where('IdCuentaAtencion', request()->Cuenta);
                            })
                        ->get();
        
        return ConsentimientoAtencionResource::collection($data);
    }

    public function buscarRepresentante(Request $request){
        $paciente = Paciente::with(['Vinculos'])->find($request->IdPaciente);
        return RepresentantePacienteResource::make($paciente);
    }

    public function revocar(Consentimiento $consentimiento, RevocarConsentimientoRequest $request){
        DB::beginTransaction();
        try {
            $data= $consentimiento->revocar($request);
            DB::commit();
            return new ConsentimientoResource($data);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }
    }

}
