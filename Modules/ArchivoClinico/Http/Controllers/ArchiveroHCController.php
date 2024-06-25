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

    public function archiveroServiciosPaginate(Request $request){
        if ($request->IdEmpleado) {
            $data = ArchiveroServicio::with(['servicio:IdServicio,Nombre'])
                                            ->where('IdEmpleado','=',$request->IdEmpleado)
                                            ->when($request->NombreServicio, function($q,$value){
                                                $q->whereHas('servicio',function($q) use($value){
                                                    $q->where('Nombre','LIKE',"%$value%");
                                                });
                                            })
                                            ->orderBy('IdArchivero','desc')
                                            ->paginate($request->itemsPerPage);   
        }else $data = [];
        return ArchiveroServicioResource::collection($data);
    }

    public function archiveroServicios(Request $request){
        if ($request->IdEmpleado) {
            $data = ArchiveroServicio::where('IdEmpleado','=',$request->IdEmpleado)
                                        ->select('IdServicio')
                                        ->get(); 
        }else $data = [];
        return response()->json($data);
    }

    public function store(Request $request)
    {   
        $this->validate($request,[
            'IdEmpleado' => 'required',
            'IdServicio' => $request->check  ? 'nullable' : 'required'
        ]);
        $result = array();
        DB::connection('sigh')->beginTransaction();
        try {
            if ($request->check) {
                $result = $this->insertAllServices($request);
            }else {
                foreach($request->IdServicio as $servicio){
                    $data = ArchiveroServicio::create([
                        'IdEmpleado'    => $request->IdEmpleado,
                        'IdServicio'    => $servicio
                    ]);
                    $nombreServicio = Consultorio::find($servicio)->Nombre;
                    $result[] = [
                        'IdArchivero' => $data->IdArchivero,
                        'IdEmpleado' => $data->IdEmpleado,
                        'IdServicio' => $servicio,
                        'servicioNombre' => $nombreServicio,
                    ];
                }
            }
            DB::connection('sigh')->commit();
            return  response()->json($result);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e, 500);
        }
    }

    public function insertAllServices(Request $request){
        $result = array();
        $servicios = Consultorio::where('idEstado',1) // traigo los servicios de acuerdo al tipo de servicio seleccionado
                                    ->when($request->IdTipoServicio, function($q, $value){
                                        $q->where('IdTipoServicio',$value);
                                    })
                                    ->select('IdServicio','Nombre')->get();

        $idsServicios = $servicios->pluck('IdServicio')->toArray();
        $serviciosAsignados = ArchiveroServicio::where('IdEmpleado',$request->IdEmpleado) // busco si tiene servicios ya asignados
                                                ->whereIn('IdServicio',$idsServicios)->get();
        foreach ($servicios as $servicio) {
            if (!$serviciosAsignados->contains('IdServicio', $servicio->IdServicio)) { // si no está en los servicios asignados los registro
                $data = ArchiveroServicio::create([
                    'IdEmpleado'    => $request->IdEmpleado,
                    'IdServicio'    => $servicio->IdServicio
                ]);
                $result[] = [
                    'IdArchivero' => $data->IdArchivero,
                    'IdEmpleado' => $data->IdEmpleado,
                    'IdServicio' => $data->IdServicio,
                    'servicioNombre' => $servicio->Nombre,
                ];
            }
        }
        return $result;
    }

    public function destroy(Request $request)
    {   
        DB::connection('sigh')->beginTransaction();
        try {
            if ($request->deleteArchivero) {
                $deleted = ArchiveroServicio::where('IdEmpleado',$request->IdEmpleado)->delete();
            }else{
                $deleted = ArchiveroServicio::find($request->IdArchivero)->delete();
            }
            
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
