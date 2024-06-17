<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Requests\RecibirTransferenciaRequest;
use Modules\Enfermeria\Http\Resources\BalanceHidricoResource;
use Modules\Enfermeria\Http\Resources\BhDetalleParametroResource;
use Modules\Enfermeria\Http\Resources\BhDetalleResource;
use Modules\Enfermeria\Models\BalanceHidrico;
use Modules\Enfermeria\Models\BalanceHidricoParametro;
use Modules\Enfermeria\Models\BhDetalle;
use PhpParser\Node\Stmt\TryCatch;

class BalanceHidricoController extends Controller
{
    public function index(Request $request)
    {
        $data = BalanceHidrico::with(['Atencion'])
                                ->where('IdAtencion',$request->IdAtencion)
                                ->paginate($request->itemsPerPage);

        return BalanceHidricoResource::collection($data);
    }

    public function save(Request $request )
    {   

        DB::beginTransaction();
        try {

            if(empty($request->IdBalanceHidrico)){
                $balance= (new BalanceHidrico())->saveData($request);
                $IdBalanceHidrico = $balance->IdBalanceHidrico;
            }else $IdBalanceHidrico = $request->IdBalanceHidrico;
            
            $detalle = (new BhDetalle())->saveData($IdBalanceHidrico, $request);
            DB::commit();

            if($request->Tipo == 'I')
                return $this->getSumDetalleIngreso($IdBalanceHidrico);
            else return $this->getSumDetalleEgreso($IdBalanceHidrico);

        } catch (\Exception $e) {

           DB::rollBack();
           return response()->json($e, 500);

        }
        
    }

    public function detalle(Request $request){

        $data['Ingreso']    =   $this->getSumDetalleIngreso($request->IdBalanceHidrico);
        $data['Egreso']     =   $this->getSumDetalleEgreso($request->IdBalanceHidrico);
        return response()->json($data);
    }

    public function getSumDetalleIngreso($IdBalanceHidrico){

        $data = BhDetalle::where('IdBalanceHidrico',$IdBalanceHidrico)
                            ->selectRaw('IdParametro,Descripcion, Turno, SUM(Valor) as Total')
                            ->whereHas('parametro', function ($q) {
                                $q->where('Tipo', BalanceHidricoParametro::INGRESO);
                            })
                            ->groupBy('IdParametro','Descripcion','Turno')
                            ->get();
        
        return BhDetalleParametroResource::collection($data);
    }

    public function getSumDetalleEgreso($IdBalanceHidrico){

        $data = BhDetalle::where('IdBalanceHidrico',$IdBalanceHidrico)
                            ->selectRaw('IdParametro,Descripcion, Turno, SUM(Valor) as Total')
                            ->whereHas('parametro', function ($q) {
                                $q->where('Tipo', BalanceHidricoParametro::EGRESO);
                            })
                            ->groupBy('IdParametro','Descripcion','Turno')
                            ->get();
        
        return BhDetalleParametroResource::collection($data);
    }

    public function historial(Request $request){

        $data = BhDetalle::where('IdBalanceHidrico',$request->IdBalanceHidrico)
                            ->where('IdParametro',$request->IdParametro)
                            ->where('Turno',$request->Turno)
                            ->get();
                            
        return BhDetalleResource::collection($data);
    }

    public function detalleDelete(Request $request){

        DB::beginTransaction();

        try {

            $data = BhDetalle::find($request->IdBhDetalle);
            $tipo = $data->Parametro->Tipo;
            $IdBalanceHidrico = $data->IdBalanceHidrico;
            $data->delete();
            DB::commit();

            if($tipo == 'I')
                return $this->getSumDetalleIngreso($IdBalanceHidrico);
            else return $this->getSumDetalleEgreso($IdBalanceHidrico);

        } catch (\Exception $e) {
            
            DB::rollBack();
            return response()->json($e, 500);
        }

    }

}
