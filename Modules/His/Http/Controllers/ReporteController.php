<?php

namespace Modules\His\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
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

      return ProductividadResource::collection($data);

   }
      
}
