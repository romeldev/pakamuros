<?php

namespace Modules\Enfermeria\Http\Controllers;

use App\SIGH\Models\Common\Auditoria;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Requests\BalanceHidricoDestroyRequest;
use Modules\Enfermeria\Http\Requests\BalanceHidricoRequest;
use Modules\Enfermeria\Http\Resources\BalanceHidricoResource;
use Modules\Enfermeria\Http\Resources\BhDetalleParametroResource;
use Modules\Enfermeria\Http\Resources\BhDetalleResource;
use Modules\Enfermeria\Models\BalanceHidrico;
use Modules\Enfermeria\Models\BalanceHidricoParametro;
use Modules\Enfermeria\Models\BhDetalle;
use Modules\Enfermeria\Models\Turno;

class BalanceHidricoController extends Controller
{
    public function index(Request $request)
    {
        $data = BalanceHidrico::with(['Atencion'])
                                ->where('IdAtencion',$request->IdAtencion)
                                ->paginate($request->itemsPerPage);

        return BalanceHidricoResource::collection($data);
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
            return  $this->getSumDetalleTipo($request->IdBalanceHidrico,$request->Tipo);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }
    }

    public function detalle(Request $request){

        $data['Ingreso']    =   $this->getSumDetalleTipo($request->IdBalanceHidrico,'I');
        $data['Egreso']     =   $this->getSumDetalleTipo($request->IdBalanceHidrico,'E');
        return response()->json($data);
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
            Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $data->IdBhDetalle, $data->getTable(), deviceName(), $data->toArray() );
            $tipo = $data->Parametro->Tipo;
            $IdBalanceHidrico = $data->IdBalanceHidrico;
            $data->delete();
            DB::commit();
            return $this->getSumDetalleTipo($IdBalanceHidrico,$tipo);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }
    }

    public function destroy(BalanceHidricoDestroyRequest $request, BalanceHidrico $balanceHidrico)
    {   
        DB::beginTransaction();
        try {
            Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $balanceHidrico->IdBalanceHidrico, $balanceHidrico->getTable(), deviceName(), $balanceHidrico->load('detalle')->toArray() );
            $deleted = $balanceHidrico->delete();
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }
    }

    public function cerrarBalance(Request $request){

        DB::beginTransaction();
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

        $turnos = Turno::data();
        $mpdf = mpdfclass(["margin_top" => 28], false);
        $mpdf->loadHeaderView('pdf.common.header_landscape_v2');
        $mpdf->loadView('enfermeria::reports.balanceHidrico.hoja-balance', compact('balanceHidrico','turnos'));
        return $mpdf->stream("Balance.pdf");
    }

    public function detalleParametroDelete(Request $request){

        DB::beginTransaction();
        try {
            $data = BhDetalle::where('IdBalanceHidrico',$request->IdBalanceHidrico)
                                ->where('IdParametro', $request->IdParametro);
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
