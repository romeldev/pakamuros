<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Requests\BalanceHidricoRequest;
use Modules\Enfermeria\Http\Resources\BalanceHidricoResource;
use Modules\Enfermeria\Http\Resources\BhDetalleParametroResource;
use Modules\Enfermeria\Http\Resources\BhDetalleResource;
use Modules\Enfermeria\Models\BalanceHidrico;
use Modules\Enfermeria\Models\BalanceHidricoParametro;
use Modules\Enfermeria\Models\BhDetalle;

class BalanceHidricoController extends Controller
{
    public function index(Request $request)
    {
        $data = BalanceHidrico::with(['Atencion'])
                                ->where('IdAtencion',$request->IdAtencion)
                                ->paginate($request->itemsPerPage);

        return BalanceHidricoResource::collection($data);
    }

    public function saveDeprecated(Request $request )
    {   

        DB::beginTransaction();
        try {

            if(empty($request->IdBalanceHidrico)){

                $balance= (new BalanceHidrico())->saveData($request);
                $IdBalanceHidrico = $balance->IdBalanceHidrico;
                $data['Balance'] = BalanceHidricoResource::make($balance);

            }else $IdBalanceHidrico = $request->IdBalanceHidrico;
            
            $detalle = (new BhDetalle())->saveData($IdBalanceHidrico, $request);
            DB::commit();

            if($request->Tipo == 'I') $data['Detalle'] = $this->getSumDetalleIngreso($IdBalanceHidrico);
            else $data['Detalle'] = $this->getSumDetalleEgreso($IdBalanceHidrico);
            
            return response()->json($data);
                
            

        } catch (\Exception $e) {

           DB::rollBack();
           return response()->json($e, 500);

        }
        
    }

    public function save( BalanceHidricoRequest $request ){

        DB::beginTransaction();
        try {

            $balance= (new BalanceHidrico())->saveData($request);
            DB::commit();
            return BalanceHidricoResource::make($balance);

        } catch (\Exception $e) {

           DB::rollBack();
           return response()->json($e, 500);

        }
        
    }

    public function saveDetalle(Request $request){

        DB::beginTransaction();
        try {
            
            $detalle = (new BhDetalle())->saveData($request);
            DB::commit();
            if($request->Tipo == 'I') return  $this->getSumDetalleIngreso($request->IdBalanceHidrico);
            else return $this->getSumDetalleEgreso($request->IdBalanceHidrico);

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
                            ->selectRaw('IdBalanceHidrico,IdParametro,Descripcion, Turno, SUM(Valor) as Total')
                            ->whereHas('parametro', function ($q) {
                                $q->where('Tipo', BalanceHidricoParametro::INGRESO);
                            })
                            ->groupBy('IdBalanceHidrico','IdParametro','Descripcion','Turno')
                            ->get();
        
        return BhDetalleParametroResource::collection($data);
    }

    public function getSumDetalleEgreso($IdBalanceHidrico){

        $data = BhDetalle::where('IdBalanceHidrico',$IdBalanceHidrico)
                            ->selectRaw('IdBalanceHidrico,IdParametro,Descripcion, Turno, SUM(Valor) as Total')
                            ->whereHas('parametro', function ($q) {
                                $q->where('Tipo', BalanceHidricoParametro::EGRESO);
                            })
                            ->groupBy('IdBalanceHidrico','IdParametro','Descripcion','Turno')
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

    public function destroy(BalanceHidrico $balanceHidrico)
    {   

        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $balanceHidrico->delete();
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function cerrarBalance(Request $request){

        DB::connection('sigh')->beginTransaction();
        try {
            $balance = BalanceHidrico::find($request->IdBalanceHidrico);
            $balance->FechaCierre = now();
            $balance->IdUsuarioCierre = userId();
            $balance->save();
            DB::commit();
            return BalanceHidricoResource::make($balance);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }

    }

    public function hojaBalance(BalanceHidrico $balanceHidrico){

        //$view = view('enfermeria::reports.balanceHidrico.hoja-balance', compact('balanceHidrico'))->render();

        $mpdf = mpdfclass(["margin_top" => 28], false);
        $mpdf->loadHeaderView('pdf.common.header_landscape_v2');
        $mpdf->loadView('enfermeria::reports.balanceHidrico.hoja-balance', compact('balanceHidrico'));
        return $mpdf->stream();
        /*$view = view('enfermeria::reports.balanceHidrico.hoja-balance', compact('balanceHidrico'))->render();
        return $view;*/

        /*$view = view('enfermeria::reports.balanceHidrico.hoja-balance', compact('balanceHidrico'));
       
        $pdf = mpdfclass(['margin_top' => 5, 'margin_bottom' => 5], false);
        
        $pdf->loadHTML($view);
        return $pdf->stream("balance.pdf");*/

    }

}
