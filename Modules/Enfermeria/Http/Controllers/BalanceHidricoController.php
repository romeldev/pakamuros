<?php

namespace Modules\Enfermeria\Http\Controllers;

use App\SIGH\Models\Common\Auditoria;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Requests\BalanceHidricoDestroyRequest;
use Modules\Enfermeria\Http\Requests\BalanceHidricoRequest;
use Modules\Enfermeria\Http\Resources\BalanceHidricoResource;
use Modules\Enfermeria\Models\BalanceHidrico;
use Modules\Enfermeria\Models\Turno;

class BalanceHidricoController extends Controller
{
    public function index(Request $request)
    {
        $data = BalanceHidrico::with(['Atencion'])
                                ->whereIn('IdAtencion', [$request->IdAtencion, $request->IdEmerHosp])
                                ->orderBy('FechaApertura', 'desc')
                                ->paginate($request->itemsPerPage);

        return BalanceHidricoResource::collection($data);
    }

    public function store( BalanceHidricoRequest $request ){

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

    public function destroy(BalanceHidricoDestroyRequest $request, BalanceHidrico $bHidrico)
    {   
        DB::beginTransaction();
        try {
            Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $bHidrico->IdBalanceHidrico, $bHidrico->getTable(), deviceName(), $bHidrico->load('detalle')->toArray() );
            $deleted = $bHidrico->delete();
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }
    }

    public function cerrarBalance(BalanceHidrico $bHidrico){

        DB::beginTransaction();
        try {
            $bHidrico->FechaCierre = now();
            $bHidrico->IdUsuarioCierre = userId();
            $bHidrico->save();
            DB::commit();
            return BalanceHidricoResource::make($bHidrico);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function abrirBalance(BalanceHidrico $bHidrico){

        DB::beginTransaction();
        try {
            $bHidrico->FechaCierre = null;
            $bHidrico->IdUsuarioCierre = null;
            $bHidrico->save();
            DB::commit();
            return BalanceHidricoResource::make($bHidrico);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function hojaBalance(BalanceHidrico $bHidrico){

        $turnos = Turno::data();
        $mpdf = mpdfclass(["margin_top" => 28], false);
        $mpdf->loadHeaderView('pdf.common.header_landscape_v2');
        $mpdf->loadView('enfermeria::reports.balanceHidrico.hoja-balance', compact('bHidrico','turnos'));
        return $mpdf->stream("Balance.pdf");
    }

}
