<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use App\SIGH\Models\Common\Auditoria;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\CentroQuirurgico\Http\Resources\BhDetalleParametroResource;
use Modules\CentroQuirurgico\Http\Resources\BhDetalleResource;
use Modules\CentroQuirurgico\Models\BalanceHidricoParametro;
use Modules\CentroQuirurgico\Models\BhDetalle;

class BalanceHidricoDetalleController extends Controller
{
    
    public function index(Request $request)
    {
        $data['Ingreso']    =   $this->getSumDetalleTipo($request->IdBalanceHidrico,'I');
        $data['Egreso']     =   $this->getSumDetalleTipo($request->IdBalanceHidrico,'E');
        return response()->json($data);
    }

    public function store(Request $request){

        DB::beginTransaction();
        try {
            $detalle = (new BhDetalle())->saveData($request);
            DB::commit();
            return  $this->getSumDetalleTipo($request->IdBalanceHidrico,$request->Tipo);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }
    }

    public function getSumDetalleTipo($IdBalanceHidrico, $tipo){
        
        $data = BhDetalle::where('IdBalanceHidrico',$IdBalanceHidrico)
                            ->selectRaw('IdBalanceHidrico,IdParametro,Descripcion, Turno, SUM(Valor) as Total')
                            ->whereHas('parametro', function ($q) use($tipo){
                                $q->where('Tipo', $tipo);
                            })
                            ->groupBy('IdBalanceHidrico','IdParametro','Descripcion','Turno')
                            ->get();
        
        return BhDetalleParametroResource::collection($data);
    }


    public function destroy(BhDetalle $bHDetalle){

        DB::beginTransaction();
        try {
            //$data = BhDetalle::find($request->IdBhDetalle);
            Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $bHDetalle->IdBhDetalle, $bHDetalle->getTable(), deviceName(), $bHDetalle->toArray() );
            $tipo = $bHDetalle->Parametro->Tipo;
            $IdBalanceHidrico = $bHDetalle->IdBalanceHidrico;
            $bHDetalle->delete();
            DB::commit();
            return $this->getSumDetalleTipo($IdBalanceHidrico,$tipo);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }
    }

    public function historial(Request $request){

        $data = BhDetalle::where('IdBalanceHidrico',$request->IdBalanceHidrico)
                            ->where('IdParametro',$request->IdParametro)
                            ->where('Turno',$request->Turno)
                            ->get();
                            
        return BhDetalleResource::collection($data);
    }

    public function detalleParametroDelete(Request $request){

        DB::beginTransaction();
        try {
            $data = BhDetalle::where('IdBalanceHidrico',$request->IdBalanceHidrico)
                                ->where('IdParametro', $request->IdParametro)
                                ->when($request->Turno, function($q, $value){
                                    $q->where('Turno', $value);
                                });
            //Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $data->IdBhDetalle, $data->getTable(), deviceName(), $data->toArray() );
            $tipo = BalanceHidricoParametro::find($request->IdParametro)->Tipo;
            $IdBalanceHidrico = $request->IdBalanceHidrico;
            $data->delete();
            DB::commit();
            return $this->getSumDetalleTipo($IdBalanceHidrico,$tipo);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }
    }

    public function detalleParametroSave(Request $request){

        DB::beginTransaction();
        try {
            $detalle = (new BhDetalle())->saveIdParametro($request);
            DB::commit();
            return  $this->getSumDetalleTipo($request->IdBalanceHidrico,$request->Tipo);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }

    }

}
