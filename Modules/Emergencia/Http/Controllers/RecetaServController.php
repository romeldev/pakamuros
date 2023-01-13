<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\TicketGenerator;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\RecetaServ;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Resources\RecetaServResource;
use Illuminate\Support\Facades\Validator;
use Modules\Emergencia\Http\Requests\RecetaServRequest;

class RecetaServController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required',
            'SecuenciaEstancia' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $atencion = Atencion::find($request->IdAtencion);

        $data = RecetaServ::with([
            'detalles.diagnostico',
            'servicio',
            'medico',
            'estado',
        ])
        ->where('IdAtencion', $atencion->IdAtencion)
        // ->where('SecuenciaEstancia', $atencion->SecuenciaEstancia)
        ->orderBy('idReceta', 'desc')
        ->when($request->IdVisitaMedica, function($query) use($request){
            return $query->where('IdVisitaMedica', $request->IdVisitaMedica);
        }, function($query) {
            // return $query->whereNull('IdVisitaMedica');
        })
        ->get();

        return RecetaServResource::collection($data);
    }

    public function store(RecetaServRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $receta = (new RecetaServ())->saveData($request);
            // return new RecetaServResource($receta);
            DB::connection('sigh')->commit();
            return new RecetaServResource($receta);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(RecetaServRequest $request, RecetaServ $recetaServ)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $recetaServ->saveData($request);
            // return new RecetaServResource($recetaServ);
            DB::connection('sigh')->commit();
            return new RecetaServResource($recetaServ);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(RecetaServ $recetaServ)
    {
        return new RecetaServResource($recetaServ);
    }

    public function destroy(RecetaServ $recetaServ)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $recetaServ->removeData();
            // return response()->json(['deleted' => true]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => true]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function ticket(RecetaServ $recetaServ)
    {
        $receta = $recetaServ;
        $title = $recetaServ->IdPuntoCarga==5? 'RECETA MEDICA': 'SOLICITUD MEDICA';
        $subTitle = $recetaServ->IdPuntoCarga==5? 'Receta': 'Solicitud';
        $view = view('emergencia::tickets.receta', compact('subTitle', 'title', 'receta'))->render();
        // return $view;
        return TicketGenerator::make($view, 80, 90);
    }
}
