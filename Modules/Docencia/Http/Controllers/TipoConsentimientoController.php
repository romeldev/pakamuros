<?php

namespace Modules\Docencia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\SIGH\Models\Common\Auditoria;
use Modules\Docencia\Http\Requests\TipoConsentimientoRequest;
use Modules\Docencia\Http\Resources\TipoConsentimientoResource;
use Modules\Docencia\Models\TipoConsentimiento;

class TipoConsentimientoController extends Controller
{

    public function index(Request $request)
    {   
        $data = TipoConsentimiento::when($request->Activo, function($query){
            $query->where('Activo', request()->Activo);
        })
        ->when($request->Descripcion, function($query){
            $query->where('Descripcion','LIKE', '%request()->Descripcion%');
        })
        ->orderBy('Id','DESC')
        //->orderBy('Hora','DESC')
        ->paginate($request->itemsPerPage);

        return TipoConsentimientoResource::collection($data);
    }


    public function create()
    {
        return view('docencia::create');
    }


    public function store(TipoConsentimientoRequest $request)
    {   
        DB::beginTransaction();
        try {
            $data= (new TipoConsentimiento())->saveData($request);
            Auditoria::Agregar( auth()->id(), Auditoria::AGREGAR, $data->Id, $data->getTable(), deviceName(), $data->toArray() );
            DB::commit();
            return new TipoConsentimientoResource($data);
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


    public function update(TipoConsentimiento $tipoConsentimiento, TipoConsentimientoRequest $request)
    {
        DB::beginTransaction();
        try {
            $data= $tipoConsentimiento->saveData($request);
            DB::commit();
            return new TipoConsentimientoResource($data);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }
    }

    public function destroy(TipoConsentimiento $tipoConsentimiento)
    {
        DB::beginTransaction();
        try {
            Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $tipoConsentimiento->Id, $tipoConsentimiento->getTable(), deviceName(), $tipoConsentimiento->toArray() );
            $deleted = $tipoConsentimiento->delete();
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    /*
    public function print(Consentimiento $consentimiento){

        $consentimiento->load([
            'Paciente',
            'TipoDocumento',
            'UsuarioRegistra',
            'UsuarioRevoca',
            'TipoConsentimiento'
        ]);

        $pdf = \App::make('snappy.pdf.wrapper');
        
        $distrito = Distritos::find(Parametro::findKey('DATOS_GENERALES.UBIGEO_HOSP'));
        
        $html = view('docencia::consentimientos.'.$consentimiento->TipoConsentimiento->Id, compact('consentimiento','distrito'))->render();

        $htmlHeader = view('reporte::historia-ce.header')->render();

        if(request()->format=='html') return $html;
        if(request()->format=='html-header') return $htmlHeader;

        $htmlHeader && $pdf->setOption('header-html', $htmlHeader);

        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '10mm');
        $pdf->setOption('margin-right', '10mm');
        $pdf->setOption('header-line', true);
        $pdf->setOption('footer-line', true);
        $pdf->setOption('margin-bottom', '20mm');
        $pdf->setOption('footer-left', '');
        $pdf->loadHTML($html);
        return $pdf->inline($consentimiento->TipoConsentimiento->Abreviatura.".pdf");

    }*/


}
