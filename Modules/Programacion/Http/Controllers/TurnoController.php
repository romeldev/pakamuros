<?php

namespace Modules\Programacion\Http\Controllers;

use App\SIGH\Models\ConsultaExterna\Turno;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Programacion\Http\Resources\TurnoResource;
use Modules\Programacion\Models\ProgramacionMedica;

class TurnoController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->getData($request);
        $records = $query->paginate($request->itemsPerPage);
        return TurnoResource::collection($records);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        DB::connection('sigh')->beginTransaction();
        try{
            $turno= (new Turno())->saveData($request);
            //return new TurnoResource($turno);
            // auditoria(ModelsTurno::tableName(), $turno->IdTurno, Auditoria::AGREGAR, "IdTurno: $turno->IdTurno");            
            DB::connection('sigh')->commit();
            return new TurnoResource($turno);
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
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, Turno $turno)
    {
        DB::connection('sigh')->beginTransaction();
        try{
            $turno->saveData($request);
           // return new TurnoResource($turno);
            // auditoria(ModelsTurno::tableName(), $turno->IdTurno, Auditoria::AGREGAR, "IdTurno: $turno->IdTurno");            
            DB::connection('sigh')->commit();
            return new TurnoResource($turno);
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
    public function destroy(Turno $turno)
    {   
        if (ProgramacionMedica::where('IdTurno', $turno->IdTurno)->exists()) {
            return response()->json([
                'error' => 'No se puede eliminar el Turno porque tiene programaciones médicas asociadas'
            ], 400); // Código 400: Bad Request
        }
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $turno->deleteData();
            //auditoria(Triaje::tableName(), $triaje->idAtencion, Auditoria::ELIMINAR, "IdAtencion: $triaje->idAtencion");
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection('sigh')->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();

            return response()->json($e->getMessage(), 500);
        }
    }

    private function getData($request) {
        $query = Turno::query()->where('Estado','1') ;
        return $query;
    }
}
