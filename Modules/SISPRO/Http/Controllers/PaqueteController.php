<?php

namespace Modules\SISPRO\Http\Controllers;

use App\Services\OpenClinic;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\SISPRO\Http\Requests\PaqueteRequest;
use Modules\SISPRO\Http\Resources\PaqueteResource;
use Modules\SISPRO\Http\Resources\PaqueteShowResource;
use Modules\SISPRO\Models\Paquete;
use App\SIGH\Models\Common\Auditoria;

class PaqueteController extends Controller
{
    public function index(Request $request)
    {
        $data = Paquete::query()
            ->with(['Resumen', 'EstadoEnvio', 'SisTrama'])
            ->orderBy('Nombre', 'desc')
            ->paginate($request->itemsPerPage?? 10)
            ;

        return PaqueteResource::collection($data);
    }

    public function store(PaqueteRequest $request)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $paquete = (new Paquete())->saveData($request);
            $a = Auditoria::Agregar( auth()->id(), Auditoria::AGREGAR, $paquete->IdPaquete, $paquete->getTable(), deviceName(), '' );
            // return new PaqueteResource($paquete);
            DB::connection('sispro')->commit();
            return new PaqueteResource($paquete);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(PaqueteRequest $request, Paquete $paquete)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $paquete->saveData($request);
            $a = Auditoria::Agregar( auth()->id(), Auditoria::MODIFICAR, $paquete->IdPaquete, $paquete->getTable(), deviceName(), '' );
            // return new PaqueteResource($paquete);
            DB::connection('sispro')->commit();
            return new PaqueteResource($paquete);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Paquete $paquete )
    {
        $paquete->load(['Estado']);
        return new PaqueteShowResource($paquete);
    }

    public function destroy(Paquete $paquete)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $deleted = $paquete->deleteData();
            $a = Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $paquete->IdPaquete, $paquete->getTable(), deviceName(), '' );
            // return response()->json(['data' => $deleted]);
            DB::connection('sispro')->commit();
            return response()->json(['data' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function enviar(Paquete $paquete)
    {
        // return response()->json(['data' => $this->fakeResponseEnvio()]);
        DB::connection('sispro')->beginTransaction();
        try {
            $envio = $paquete->enviar();
            $data = [
                'envio' => $envio,
                'paquete' => new PaqueteResource($paquete)
            ];

            DB::connection('sispro')->commit();
            return response()->json(['data' => $data]);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function consultar(Paquete $paquete)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $consulta = $paquete->consultar();
            $data = [
                'consulta' => $consulta,
                'paquete' => new PaqueteResource($paquete)
            ];
            // return response()->json(['data' => $data]);
            DB::connection('sispro')->commit();
            return response()->json(['data' => $data]);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function downloadZip(Paquete $paquete)
    {
        // $filepath = $paquete->Filepath;
        // $filepath = $paquete->FilepathRespaldo;
        $filepath = $paquete->FilepathGenerados;

        $archivo = file_get_contents($filepath);

        $contentType = mime_content_type($filepath);

        return response($archivo, 200)
            ->header('Content-Type', $contentType)
            ->header('Content-Disposition', 'attachment; filename="'.$paquete->Nombre.'"');  
    }

    public function consultarObservacionesOc(Paquete $paquete)
    {
        $openClinic = new OpenClinic();
        $res = $openClinic->consultarObservaciones($paquete->Nombre);
        $res['paquete'] = new PaqueteResource($paquete);
        return response()->json(['data' => $res]);
    }

    
}
