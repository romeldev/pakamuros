<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\FuenteFinanciamientoRequest;
use Modules\Common\Http\Resources\FuenteFinanciamientoResource;
use Modules\Facturacion\Models\FuenteFinanciamiento;
use Modules\Facturacion\Models\FuenteFinanciamientoTarifa;

class FuenteFinanciamientoController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {   
        $data = FuenteFinanciamiento::with(['tipoFinanciador:idTipoFinanciador,nombre,codigo',
                                            'tipoConceptoFarmacia:idTipoConcepto,Concepto',
                                            'areaTramitaSeguros:idAreaTramitaSeguros,Descripcion','tarifario:idTipoFinanciamiento'])
                                        ->when($request->IdFuenteFinanciamiento, function($q, $value){
                                            $q->where("IdFuenteFinanciamiento", "like", "%{$value}%");
                                        })
                                        ->when($request->Descripcion, function($q, $value){
                                            $q->where("Descripcion", "like", "%{$value}%");
                                        })
                                        ->when($request->idTipoFinanciador, function($q, $value){
                                            $q->where("idTipoFinanciador", "=", $value);
                                        })
                                        ->when($request->idTipoConceptoFarmacia, function($q, $value){
                                            $q->where("idTipoConceptoFarmacia", "=", $value);
                                        })
                                        ->orderBy('IdFuenteFinanciamiento')
                                        ->paginate($request->itemsPerPage);
        return FuenteFinanciamientoResource::collection($data);
       
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create(FuenteFinanciamientoRequest $request)
    {   
        
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(FuenteFinanciamientoRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $data= (new FuenteFinanciamiento())->saveData($request);
            $this->addTarifas($request->tarifas, $request->IdFuenteFinanciamiento);
            DB::connection('sigh')->commit();
            return new FuenteFinanciamientoResource($data);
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
    public function update(FuenteFinanciamientoRequest $request, FuenteFinanciamiento $fuenteFinanciamiento)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $fuenteFinanciamiento->saveData($request);
            if ($request->modificaTarifario) {
                FuenteFinanciamientoTarifa::where('idFuenteFinanciamiento','=',$request->IdFuenteFinanciamiento)->delete();
                $this->addTarifas($request->tarifas, $request->IdFuenteFinanciamiento);
            }
            
            DB::connection('sigh')->commit();
            return new FuenteFinanciamientoResource($fuenteFinanciamiento);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    private function addTarifas($tarifas, $IdFuenteFinanciamiento){
        foreach ($tarifas as $tarifa) {
            FuenteFinanciamientoTarifa::create([
                'idFuenteFinanciamiento' => $IdFuenteFinanciamiento,
                'idTipoFinanciamiento' =>   $tarifa['value']
            ] 
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(FuenteFinanciamiento $fuenteFinanciamiento)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            FuenteFinanciamientoTarifa::where('idFuenteFinanciamiento','=',$fuenteFinanciamiento->IdFuenteFinanciamiento)->delete();
            $deleted = $fuenteFinanciamiento->delete();
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
