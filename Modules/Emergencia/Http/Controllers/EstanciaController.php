<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\Models\Common\Estancia;
use App\SIGH\Negocios\EstanciaAdmin;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\EstanciaDeleteRequest;
use Modules\Emergencia\Http\Requests\EstanciaReceiveRequest;
use Modules\Emergencia\Http\Requests\EstanciaRequest;
use Modules\Emergencia\Http\Resources\EstanciaResource;

class EstanciaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'IdAtencion' => 'required'
        ]);

        // $atencion = Atencion::find($request->IdAtencion);
        $data = Estancia::where('IdAtencion', $request->IdAtencion)
            ->with(['medicoEnvia.empleado', 'medicoRecibe.empleado', 'servicio', 'cama', 'diagnostico'])
            ->orderBy('Secuencia', 'desc')->get();

        return EstanciaResource::collection($data);
    }

    public function store(EstanciaRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // $estancia = (new Estancia())->saveData($request);
            $estancia = new EstanciaAdmin();
            $estancia->saveData($request);
            // return new EstanciaResource($estancia);
            DB::connection('sigh')->commit();
            return new EstanciaResource($estancia);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Estancia $estancia)
    {
        return new EstanciaResource($estancia);
    }

    public function update(EstanciaRequest $request, $id)
    {
        dd('NOT IMPLEMENT YET');

        // DB::connection('sigh')->beginTransaction();
        // try {
        //     DB::connection('sigh')->commit();
        // } catch (\Exception $e) {
        //     DB::connection('sigh')->rollBack();
        //     return response()->json($e->getMessage(), 500);
        // }
    }

    public function destroy(EstanciaDeleteRequest $request, EstanciaAdmin $estancia)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $estancia->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection('sigh')->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function receive(EstanciaReceiveRequest $request, EstanciaAdmin $estancia)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $estancia->receive($request->IdCama);
            // return new EstanciaResource($estancia);
            DB::connection('sigh')->commit();
            return new EstanciaResource($estancia);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
