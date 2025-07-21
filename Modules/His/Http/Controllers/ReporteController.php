<?php

namespace Modules\His\Http\Controllers;

use App\Exports\ProgramacionMedica;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\His\Http\Resources\ProductividadResource;
use Modules\His\Models\HisAtencion;
use Modules\His\Models\HisEstado;

class ReporteController extends Controller
{
   public function productividad(Request $request){
      $data = HisAtencion::with(['UsuarioEnvia'])
                     ->whereDate('FechaIngreso','>=',$request->FechaDesde)
                     ->whereDate('FechaIngreso','<=', $request->FechaHasta)
                     ->where('IdEstado', HisEstado::ENVIADO)
                     ->select('IdUsuarioEnvio', DB::raw('count(*) as Total'))
                     ->groupBy('IdUsuarioEnvio')
                     ->get();
      //dd($data);               
      return ProductividadResource::collection($data);
   }

   public function programacionMedicaExportExcel(Request $request){
      $data = $this->getProgramacionMedica($request)->get();
      return Excel::download(new ProgramacionMedica ($data,$request->fecha_desde,$request->fecha_hasta), 'ProgramacionMedica.xlsx');
   }

   public function programacionMedica(Request $request){

      return $this->getProgramacionMedica($request)->paginate($request->itemsPerPage);

   }
      
}
