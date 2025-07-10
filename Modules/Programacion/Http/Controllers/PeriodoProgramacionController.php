<?php

namespace Modules\Programacion\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Programacion\Http\Requests\PeriodoProgramacionRequest;
use Modules\Programacion\Http\Resources\PeriodoProgramacionResource;
use Modules\Programacion\Models\PeriodoProgramacion;
use Modules\Programacion\Models\ProgramacionMedica;

class PeriodoProgramacionController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request )
    {
        $data = PeriodoProgramacion::query()
            ->orderBy('Anio', 'desc')
            ->orderBy('Mes', 'desc')
            ->paginate($request->itemsPerPage ?? 10);
        return PeriodoProgramacionResource::collection($data);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('programacion::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(PeriodoProgramacionRequest $request)
    {
        
        DB::connection('sigh')->beginTransaction();
        try{
            $periodo =(new PeriodoProgramacion())->saveData($request);
            //return new TurnoResource($turno);
            // auditoria(ModelsTurno::tableName(), $turno->IdTurno, Auditoria::AGREGAR, "IdTurno: $turno->IdTurno");            
            DB::connection('sigh')->commit();
            return new PeriodoProgramacionResource($periodo);
        }catch(\Exception $e){
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(),500);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('programacion::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('programacion::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(PeriodoProgramacionRequest $request, PeriodoProgramacion $periodo)
    {
        DB::connection('sigh')->beginTransaction();
        try{
            $periodo->saveData($request);
           // return new TurnoResource($turno);
            // auditoria(ModelsTurno::tableName(), $turno->IdTurno, Auditoria::AGREGAR, "IdTurno: $turno->IdTurno");            
            DB::connection('sigh')->commit();
            return new PeriodoProgramacionResource($periodo);
        }catch(\Exception $e){
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(),500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(PeriodoProgramacion $periodo)
    {   
        if (ProgramacionMedica::where('IdPeriodoProgramacion', $periodo->IdPeriodoProgramacion)->exists()) {
            return response()->json([
                'error' => 'No se puede eliminar el Periodo porque tiene programaciones médicas asociadas'
            ], 400); // Código 400: Bad Request
        }
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $periodo->deleteData();
            //auditoria(Triaje::tableName(), $triaje->idAtencion, Auditoria::ELIMINAR, "IdAtencion: $triaje->idAtencion");
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection('sigh')->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();

            return response()->json($e->getMessage(), 500);
        }
    }
}
