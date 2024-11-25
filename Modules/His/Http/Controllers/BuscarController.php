<?php

namespace Modules\His\Http\Controllers;

use App\Http\Resources\Buscar\DiagnosticosResource;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Common\Models\Empleado;
use Modules\His\Http\Resources\ActividadResource;
use Modules\His\Http\Resources\ItemResource;
use Modules\His\Models\HisActividad;
use Modules\Programacion\Models\Medico;

class BuscarController extends Controller
{
    
    public function buscarMedico(Request $request)
    {   
       $data = $request->data;
       if ($data) {
            return Medico::when($request->data, function($q,$value){
                        $q->whereHas('empleado', function($q) use($value){
                        $q->whereRaw("CONCAT(ApellidoPaterno,' ',ApellidoMaterno, ' ',Nombres) LIKE ?", ["%$value%"]); 
                        });
                    })
                    ->DisplaySelectHis();
       }
       return [];
        
    }

    public function buscarEmpleado(Request $request){
        $data = $request->data;

        if ($data) {
            return Empleado::when($request->data, function($q,$value){
                $q->whereRaw("CONCAT(ApellidoPaterno,' ',ApellidoMaterno, ' ',Nombres) LIKE ?", ["%$value%"]); 
            })
            ->DisplaySelectHis();
        }

        return [];

    }

    public function buscarActividad(Request $request){
        $tipo = $request->IdTipoActividad;
        //dd($tipo);
        $data = HisActividad::query()
            ->when($request->search, function($q) use($request) {
                $q->where(function($q) use($request) {
                    $q->where('Codigo', 'like', "{$request->search}%");
                    $q->orWhere('Descripcion', 'like', "%{$request->search}%");
                });
            })
            ->when($tipo, function($q, $value){
                //dd($value);
                $q->where('IdTipoActividad',$value);
            })
            ->where('Estado', true)
            //->select('IdDiagnostico as IdItem','Descripcion as Nombre','CodigoSis','codigoCIEsinPto as CodigoX')
            ->orderBy('Codigo')
            //->orderBy('Descripcion')
            ->paginate($request->itemsPerPage?? 10);

            return ItemResource::collection($data);

        /*if($tipo == 'CX'){ // diagnosticos

            $data = Diagnostico::query()
            ->when($request->IdDiagnostico, function($q) use($request) {
                $q->where('IdDiagnostico', $request->IdDiagnostico);
            }, function($q) use($request) {

                $q->where(function($q) use($request) {
                    $q->where('CodigoCIE10', 'like', "{$request->search}%");
                    $q->orWhere('Descripcion', 'like', "%{$request->search}%");
                });

            })
            ->where('EsActivo', true)
            ->select('IdDiagnostico as IdItem','Descripcion as Nombre','CodigoSis','codigoCIEsinPto as CodigoX')
            ->orderBy('CodigoCIE10')
            ->orderBy('Descripcion')
            ->paginate($request->itemsPerPage?? 10);

            return ItemResource::collection($data);

        }else if($tipo == 'CP'){ //procedimientos

            $data = CatalogoServicio::where('EsCPT', 1)
                                    ->where('idEstado',1)
                                    ->where(function ($q) use ($request) {
                                        $q->where('Nombre', 'like', "%{$request->search}%")
                                        ->orWhere('Codigo','like', "%{$request->search}%");
                                    })
                                    ->select('IdProducto as IdItem','Codigo as CodigoX','Nombre')
                                    ->orderBy('Nombre')
                                    ->paginate($request->itemsPerPage ?? 10);
            return ItemResource::collection($data);
        }*/
        
    }

    
}
