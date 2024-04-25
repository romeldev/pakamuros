<?php

namespace Modules\Refcon\Http\Controllers;

use App\Services\ServicioRefcon;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\TipoReferencia;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Models\Establecimiento;
use Modules\Firma\Models\Documento;
use Modules\Refcon\Http\Requests\ContrareferenciaBuscarCuentaRequest;
use Modules\Refcon\Http\Requests\ContrareferenciaRequest;
use Modules\Refcon\Http\Resources\ContrareferenciaResource;
use Modules\Refcon\Http\Resources\ContrareferenciaShowResource;
use Modules\Refcon\Models\Contrareferencia;
use Modules\Refcon\Models\SolicitudPaciente;

class ContrareferenciaController extends Controller
{
    public function index(Request $request)
    {   
        $data = Contrareferencia::query()
            ->with([
                'Atencion.Cuenta',
                'EstabDestino',
                'SolicitudPaciente',
                'SolicitudResponsable',
                'CondicionPacienteCon',
                'CalificacionReferencia',
                'Estado',
                'Documento',
            ])
            ->when($request->BuscarPor=='Numero' && $request->BuscarTexto, function($query) use ($request){
                $query->where('Numero', $request->BuscarTexto);
            })
            ->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function($query) use ($request){
                $query->whereHas('Atencion', function($query) use ($request){
                    $query->where('IdCuentaAtencion', $request->BuscarTexto);
                });
            })
            ->when($request->BuscarPor=='NumeroHistoria' && $request->BuscarTexto, function($query) use ($request){
                $query->whereHas('Paciente', function($query) use ($request){
                    $query->where('NroHistoria', $request->BuscarTexto);
                });
            })
            ->when(trim($request->IdEstado)!=='', function($query) use ($request){
                $query->where('IdEstado', $request->IdEstado);
            })
            ->orderBy('FechaRegistro', 'desc')
            ->paginate($request->itemsPerPage?? 10);

        return ContrareferenciaResource::collection($data);
    }

    public function store(ContrareferenciaRequest $request)
    {
        DB::beginTransaction();
        try {
            $contrareferencia = (new Contrareferencia())->saveData($request);
            // return new ContrareferenciaResource($contrareferencia);
            DB::commit();
            return new ContrareferenciaResource($contrareferencia);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(ContrareferenciaRequest $request, Contrareferencia $contrareferencia)
    {
        DB::beginTransaction();
        try {
            $contrareferencia->saveData($request);
            // return new ContrareferenciaResource($contrareferencia);
            DB::commit();
            return new ContrareferenciaResource($contrareferencia);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Contrareferencia $contrareferencia)
    {
        return new ContrareferenciaShowResource($contrareferencia);
    }

    public function trama(Contrareferencia $contrareferencia)
    {
        return response()->json($contrareferencia->trama);
    }

    public function destroy(Request $request, Contrareferencia $contrareferencia)
    {
        DB::beginTransaction();
        try {
            $deleted = $contrareferencia->deleteData($request);
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function hoja(Request $request, Contrareferencia $contrareferencia)
    {
        $doc = $contrareferencia->saveDocumento(
            $contrareferencia->makeDocumento('b64'),
            ['title' => 'CONTRAREF-'.$contrareferencia->NroContrareferencia]
        );
        return $doc->content('inline');
    }

    public function enviar(Request $request, Contrareferencia $contrareferencia)
    {
        DB::beginTransaction();
        try {
            $data = $contrareferencia->enviar();
            if($data['success']) {
                $data['solicitud'] = new ContrareferenciaShowResource($contrareferencia);
            }   
            // return response()->json(['data' => $data]);
            DB::commit();
            return response()->json(['data' => $data]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function buscarCuenta(ContrareferenciaBuscarCuentaRequest $request)
    {
        $atencion = Atencion::where('IdCuentaAtencion', $request->NroCuenta)->first();

        $contrareferencia = Contrareferencia::generateData($atencion->IdAtencion);

        return new ContrareferenciaShowResource($contrareferencia);
    }

    public function buscarReferencia(ContrareferenciaBuscarCuentaRequest $request)
    {
        $atencion = Atencion::where('IdCuentaAtencion', $request->NroCuenta)->first();

        $CodigoEstab = param('DATOS_GENERALES.CODIGO');
        $NroDocumento = $atencion->Paciente->NroDocumento;
        $IdTipoDocumento = $atencion->Paciente->DocIdentidad->CodigoRefcon;

        $dataRef = (new ServicioRefcon())->consultaReferenciaPaciente($CodigoEstab, $IdTipoDocumento, $NroDocumento);
        $items = $dataRef['data']?? [];

        $items = collect($items)->map(function($item){
            $estabOrigen = Establecimiento::where('Codigo', fill($item['codigoEstablecimientoOrigen'], '0', 5))->first();
            $codigoReferenciaFormat = Contrareferencia::formatNroReferencia($item['numeroReferencia']);
            $item['codigoReferenciaFormat'] = $codigoReferenciaFormat;
            $item['descEstablecimientoOrigen'] = $estabOrigen? $estabOrigen->Nombre: '';
            return $item;
        });

        $nroReferenciaFormat = Contrareferencia::formatNroReferencia(
            $atencion->DatosAdicionales->NroReferenciaOrigen,
            $atencion->DatosAdicionales->EstablecimientoOrigen->Codigo
        );

        $data = $items->where('codigoReferenciaFormat', $nroReferenciaFormat);

        $data = $data->values()->toArray();

        return response()->json(['data' => $data]);
    }
}
