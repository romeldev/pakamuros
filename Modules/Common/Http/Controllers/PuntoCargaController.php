<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\SIGH\Models\Facturacion\PuntoCarga;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\PuntoCargaRequest;
use Modules\Common\Http\Resources\PuntoCargaResource;

class PuntoCargaController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {   
        $data  = PuntoCarga::leftJoin('Servicios as s', 'FactPuntosCarga.idServicio', '=', 's.IdServicio')
                                ->leftJoin('Ups as u','FactPuntosCarga.IdUPS','=','u.IdUps')
                                ->select('FactPuntosCarga.*', 's.Nombre as NombreServicio','u.Denominacion as NombreUps')
                                ->when($request->IdPuntoCarga, function($q, $value){
                                    $q->where("IdPuntoCarga", "like", "%{$value}%");
                                })
                                ->when($request->Descripcion, function($q, $value){
                                    $q->where("Descripcion", "like", "%{$value}%");
                                })
                                ->when($request->IdUPS, function($q, $value){
                                    $q->where("FactPuntosCarga.IdUPS", "=", $value);
                                })
                                ->when($request->idServicio, function($q, $value){
                                    $q->where("FactPuntosCarga.idServicio", "=", $value);
                                })
                                ->orderBy('IdPuntoCarga')
                                ->paginate($request->itemsPerPage);
        return PuntoCargaResource::collection($data);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
       return view('common::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(PuntoCargaRequest $request)
    {   
        DB::connection('sigh')->beginTransaction();
        try {
            $data= (new PuntoCarga())->saveData($request);
            DB::connection('sigh')->commit();
            return new PuntoCargaResource($data);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e, 500);
        }
       
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('common::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('common::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(PuntoCargaRequest $request, PuntoCarga $puntoCarga)
    {   
        DB::connection('sigh')->beginTransaction();
        try {
            $puntoCarga->saveData($request);
            DB::connection('sigh')->commit();
            return new PuntoCargaResource($puntoCarga);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(PuntoCarga $puntoCarga)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $puntoCarga->delete();
            // return response()->json(['deleted' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
