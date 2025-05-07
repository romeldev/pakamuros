<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\CentroQuirurgico\Models\RespuestaChecklist;
use Modules\CentroQuirurgico\Http\Resources\RespuestaChecklistResource;

class RespuestaChecklistController extends Controller
{
    public function index(Request $request)
    {
        
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
  
            $record = (new RespuestaChecklist())->saveData($request->all());
            DB::commit();
            return response()->json(['message' => 'Registro creado con éxito'], 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public function show(RespuestaChecklist $seguimiento)
    {
        return response()->json(RespuestaChecklistResource::make($seguimiento));
    }

    public function update(Request $request)
    {
        try {;
            
            DB::beginTransaction();

 
            $RespuestaChecklist = RespuestaChecklist::where('IdSolicitud',$request->IdSolicitudSop)->first();
            $RespuestaChecklist->Respuesta =  $request->resultados;
            $RespuestaChecklist->save();
 

            // $record = $seguimiento->saveData($request->all());
            DB::commit();
            return response()->json(['message' => 'Registro actualizado con éxito'], 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public function destroy(RespuestaChecklist $seguimiento)
    {
        try {
            DB::beginTransaction();
            DB::commit();
            return response()->json(['message' => 'Registro eliminado con éxito'], 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }


}
