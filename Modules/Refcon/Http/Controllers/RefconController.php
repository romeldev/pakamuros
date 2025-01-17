<?php

namespace Modules\Refcon\Http\Controllers;

use App\Services\ServicioRefcon;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Illuminate\Routing\Controller;
use Modules\Refcon\Http\Requests\BuscarPacienteRequest;
use Modules\Refcon\Http\Resources\BuscarPacienteResource;
use Illuminate\Http\Request;
use Modules\Facturacion\Models\CatalogoServicio;
use Modules\Refcon\Http\Resources\BuscarDiagnosticoResource;
use Modules\Refcon\Http\Resources\BuscarMedicamentoResource;
use Modules\Refcon\Http\Resources\BuscarProcedimientoResource;
use Illuminate\Support\Facades\Validator;
use Modules\Common\Models\Empleado;
use Modules\Refcon\Http\Resources\BuscarResponsableResource;
use Modules\Refcon\Http\Resources\ConsultaReferenciaResource;

class RefconController extends Controller
{
    public function buscarPaciente(BuscarPacienteRequest $request)
    {
        $data = Paciente::query()
            ->where('IdDocIdentidad', $request->CodigoDocumento)
            ->where('NroDocumento', $request->NroDocumento)
            ->first();


        return new BuscarPacienteResource($data);
    }

    public function buscarDiagnosticos(Request $request)
    {
        $data = Diagnostico::query()
            ->when($request->Codigo, function($q, $value){
                $q->where('codigoCIEsinPto', 'like', "%$value%");
            })
            ->when($request->Descripcion, function($q, $value){
                $q->where('Descripcion', 'like', "%$value%");
            })
            ->where('EsActivo', true)
            ->orderBy('Descripcion')
            ->orderBy('codigoCIEsinPto')
            ->paginate($request->itemsPerPage?? 10);

        return BuscarDiagnosticoResource::collection($data);
    }

    public function buscarResponsable(Request $request)
    {
        $data = Empleado::query()
            ->where('idTipoDocumento', $request->CodigoDocumento)
            ->where('NroDocumento', $request->NroDocumento)
            ->firstOrFail();

        return new BuscarResponsableResource($data);

        // if($data) {
        //     return [
        //         'success' => true,
        //         'data' => new BuscarResponsableResource($data),
        //     ];
        // }else {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'No se encontró el responsable',
        //     ]);
        // }
    }

    public function buscarDiagnosticoCiex($ciex)
    {
        $servicioRefcon = new ServicioRefcon();
        $res = $servicioRefcon->fetchInterop(
            'get', 'refcon-interoperabilidad/v1.0/listadoCiex',
            ['idCiex' => $ciex]
        );
        return response()->json($res);
    }

    public function buscarMedicamentos(Request $request)
    {
        $data = CatalogoBienInsumo::query()
            ->when($request->Codigo, function($q, $value){
                $q->where('Codigo', 'like', "%$value%");
            })
            ->when($request->Descripcion, function($q, $value){
                $q->where('Nombre', 'like', "%$value%");
            })
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage?? 10);

        return BuscarMedicamentoResource::collection($data);
    }

    public function buscarProcedimientos(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Grupo' => 'required|in:P,I,L',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = CatalogoServicio::query()
            ->when($request->Codigo, function($q, $value){
                $q->where('Codigo', 'like', "%$value%");
            })
            ->when($request->Descripcion, function($q, $value){
                $q->where('Nombre', 'like', "%$value%");
            })
            ->when($request->Grupo!='P', function($q) use($request) {
                $value = $request->Grupo;
                $q->whereHas('Puntos.PuntoCarga', function($q) use($value){
                    $q->where('TipoPunto', $value);
                });
            })
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage?? 10);

        return BuscarProcedimientoResource::collection($data);
    }


    public function consultaReferencia(Request $request)
    {
        $servicioRefcon = new ServicioRefcon();
        
        if($request->TipoConsulta==='consultaReferenciaPaciente') {

            $res = $servicioRefcon->consultaReferenciaPaciente(
                $request->CodigoEstab,
                $request->IdTipoDocumento,
                $request->NumeroDocumento,
            );

            if($res['success']){
                $consultas = $res['data']->sortByDesc('FechaEnvio');


                $consultas->load([
                	'Estado',
                	'UpssOrigen',
                	'UpssDestino',
                	'IpressOrigen',
                	'Especialidad',
                ]);

                $res['data'] = ConsultaReferenciaResource::collection($consultas);
            }
            return response()->json($res);
        }

        if($request->TipoConsulta==='consultaReferencia') {

            dd('aki');
            
            $res = $servicioRefcon->consultaReferencia(
                $request->CodigoEstab,
                $request->IdTipoDocumento,
                $request->NumeroDocumento,
            );

            if($res['success']){
                $res['data'] = [$res['data']];
                $data = collect($res['data'])->sortBy('fechaEnvio')->values();
                $res['data'] = ConsultaReferenciaResource::collection($data);
            }
            return response()->json($res);
        }
    }
}
