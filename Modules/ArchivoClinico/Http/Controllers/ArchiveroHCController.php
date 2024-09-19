<?php

namespace Modules\ArchivoClinico\Http\Controllers;

use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ArchivoClinico\Http\Resources\ArchiveroHcResource;
use Modules\ArchivoClinico\Http\Resources\ArchiveroServicioResource;
use Modules\ArchivoClinico\Models\ArchiveroServicio;
use Modules\Programacion\Models\Consultorio;

class ArchiveroHCController extends Controller
{
    use ValidatesRequests;

    public function index(Request $request)
    {   
        $data = ArchiveroServicio::with(['empleado:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres,DNI'])
                                   ->when($request->DNI, function($q, $value){
                                        $q->whereHas('empleado',function($q) use ($value){
                                            $q->where('DNI','LIKE',"%$value%");
                                        });
                                   })
                                   ->when($request->ApellidoPaterno, function($q, $value){
                                        $q->whereHas('empleado',function($q) use ($value){
                                            $q->where('ApellidoPaterno','LIKE',"%$value%");
                                        });
                                    })
                                    ->when($request->ApellidoMaterno, function($q, $value){
                                        $q->whereHas('empleado',function($q) use ($value){
                                            $q->where('ApellidoMaterno','LIKE',"%$value%");
                                        });
                                    })
                                    ->when($request->Nombres, function($q, $value){
                                        $q->whereHas('empleado',function($q) use ($value){
                                            $q->where('Nombres','LIKE',"%$value%");
                                        });
                                    })
                                    ->select('IdEmpleado')
                                    ->groupBy('IdEmpleado')
                                    ->paginate($request->itemsPerPage);

        return ArchiveroHcResource::collection($data);
    }

    public function archiveroServicios(Request $request){

        $data = ArchiveroServicio::with(['servicio:IdServicio,Nombre'])
                                        ->where('IdEmpleado','=',$request->IdEmpleado)
                                        ->when($request->NombreServicio, function($q,$value){
                                            $q->whereHas('servicio',function($q) use($value){
                                                $q->where('Nombre','LIKE',"%$value%");
                                            });
                                        })
                                        ->orderBy('IdArchivero','desc')
                                        ->paginate($request->itemsPerPage);

        return ArchiveroServicioResource::collection($data);
    }

    public function archiveroServiciosAll(Request $request){

        $data = ArchiveroServicio::where('IdEmpleado','=',$request->IdEmpleado)
                                    ->select('IdServicio')
                                    ->get(); 

        return response()->json($data);
    }

    public function store(Request $request)
    {   
        $this->validate($request,[
            'IdEmpleado' => 'required',
            'IdServicio' => $request->check  ? 'nullable' : 'required'
        ]);
        
        DB::connection('sigh')->beginTransaction();
        try {
            $result = (new ArchiveroServicio())->saveData($request);

            DB::connection('sigh')->commit();
            return  response()->json($result);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e, 500);
        }
    }

    public function destroy(Request $request)
    {   
        DB::connection('sigh')->beginTransaction();
        try {
            if ($request->deleteArchivero) {
                ArchiveroServicio::where('IdEmpleado',$request->IdEmpleado)->delete();
                $count = 0;
            }else{
                ArchiveroServicio::find($request->IdArchivero)->delete();
                $count  = ArchiveroServicio::where('IdEmpleado',$request->IdEmpleado)->count();
            }
            
            DB::connection('sigh')->commit();
            return response()->json(['count' => $count]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
