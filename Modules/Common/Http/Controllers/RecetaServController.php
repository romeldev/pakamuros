<?php

namespace Modules\Common\Http\Controllers;

use App\Services\TicketGenerator;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Common\RecetaServ;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Resources\RecetaServResource;
use Illuminate\Support\Facades\Validator;
use Modules\Common\Http\Requests\RecetaServRequest;
use Modules\Common\Models\Empleado;

class RecetaServController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required',
            'IdEvolucion' => 'nullable',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = RecetaServ::with([
            'detalles.diagnostico',
            'detalles.item',
            'servicio',
            'medico',
            'estado',
        ])
        ->whereHas('atencion', function ($query) use ($request) {
            $query->where('IdAtencion', $request->IdAtencion);
        })
        ->when($request->IdEvolucion, function ($query) use ($request) {
            $query->where('IdEvolucion', $request->IdEvolucion);
        })
        ->orderby('FechaReceta', 'desc')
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

    public function ticket(Request $request, RecetaServ $recetaServ)
    {
        $receta = $recetaServ;
        $usuarioImprime = getUserAuth()->ApellidosNombres ?? 'Desconocido';
        $receta->load(['Diagnosticos', 'Detalles.Item']);
        $view = view('emergencia::tickets.receta-serv', compact('receta','usuarioImprime'))->render();

        if($request->format=='html'){
            return $view;
        }
        return TicketGenerator::make($view, 80, 90);
    }
}
