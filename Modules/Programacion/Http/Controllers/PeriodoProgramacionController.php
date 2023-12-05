<?php

namespace Modules\Programacion\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Programacion\Http\Resources\PeriodoProgramacionResource;
use Modules\Programacion\Models\PeriodoProgramacion;

class PeriodoProgramacionController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request )
    {
        $query = PeriodoProgramacion::query();
        $records=$query->paginate($request->itemsPerPage);
        return PeriodoProgramacionResource::collection($records);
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
    public function store(Request $request)
    {
        
        DB::connection('sis_rrhh')->beginTransaction();
        try{
            $periodo =(new PeriodoProgramacion())->saveData($request);
            //return new TurnoResource($turno);
            // auditoria(ModelsTurno::tableName(), $turno->IdTurno, Auditoria::AGREGAR, "IdTurno: $turno->IdTurno");            
            DB::connection('sis_rrhh')->commit();
            return new PeriodoProgramacionResource($periodo);
        }catch(\Exception $e){
            DB::connection('sis_rrhh')->rollBack();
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
    public function update(Request $request, PeriodoProgramacion $periodo)
    {
        DB::connection('sis_rrhh')->beginTransaction();
        try{
            $periodo->saveData($request);
           // return new TurnoResource($turno);
            // auditoria(ModelsTurno::tableName(), $turno->IdTurno, Auditoria::AGREGAR, "IdTurno: $turno->IdTurno");            
            DB::connection('sis_rrhh')->commit();
            return new PeriodoProgramacionResource($periodo);
        }catch(\Exception $e){
            DB::connection('sis_rrhh')->rollBack();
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
        DB::connection('sis_rrhh')->beginTransaction();
        try {
            $deleted = $periodo->deleteData();
            //auditoria(Triaje::tableName(), $triaje->idAtencion, Auditoria::ELIMINAR, "IdAtencion: $triaje->idAtencion");
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection('sis_rrhh')->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection('sis_rrhh')->rollBack();

            return response()->json($e->getMessage(), 500);
        }
    }
}
