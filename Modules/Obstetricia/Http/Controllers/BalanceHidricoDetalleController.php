<?php

namespace Modules\Obstetricia\Http\Controllers;

use App\SIGH\Models\Common\Auditoria;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Obstetricia\Http\Resources\BhDetalleParametroResource;
use Modules\Obstetricia\Http\Resources\BhDetalleResource;
use Modules\Obstetricia\Models\BalanceHidricoParametro;
use Modules\Obstetricia\Models\BhDetalle;

class BalanceHidricoDetalleController extends Controller
{

    public function index(Request $request)
    {
        $data = [
            'Ingreso' => $this->getSumDetalleTipo($request->IdBalanceHidrico, 'I'),
            'Egreso'  => $this->getSumDetalleTipo($request->IdBalanceHidrico, 'E'),
        ];
    
        if ($request->TipoServicio == 3) {
            // 1️⃣ Obtener el último balance hídrico
            $latest = DB::table('EnfBalanceHidrico as bh')
                ->join('sigh.dbo.AtencionesEstanciaHospitalaria as ae', 'bh.IdEstanciaHospitalaria', '=', 'ae.IdEstanciaHospitalaria')
                ->join('sigh.dbo.Servicios as s', 's.IdServicio', '=', 'ae.IdServicio')
                ->where('bh.IdAtencion', $request->IdAtencion)
                ->whereIn('s.IdTipoServicio', [2, 3])
                ->orderBy('bh.FechaApertura', 'desc')
                ->first();
    
            // 2️⃣ Si coincide el último con el recibido → hacer suma agrupada
            if ($latest && $latest->IdBalanceHidrico == $request->IdBalanceHidrico) {
                $sumQuery = DB::table('EnfBalanceHidrico as bh')
                    ->join('sigh.dbo.AtencionesEstanciaHospitalaria as ae', 'bh.IdEstanciaHospitalaria', '=', 'ae.IdEstanciaHospitalaria')
                    ->join('sigh.dbo.Servicios as s', 's.IdServicio', '=', 'ae.IdServicio')
                    ->join('EnfBhDetalle as bhd', 'bhd.IdBalanceHidrico', '=', 'bh.IdBalanceHidrico')
                    ->join('EnfBhParametros as p', 'p.IdParametro', '=', 'bhd.IdParametro')
                    ->where('bh.IdAtencion', $request->IdAtencion)
                    ->where('bh.IdBalanceHidrico', '<>', $request->IdBalanceHidrico)
                    ->whereIn('s.IdTipoServicio', [2, 3])
                    ->select('p.Tipo', DB::raw('SUM(bhd.Valor) as total'))
                    ->groupBy('p.Tipo')
                    ->get();
    
                // Inicializar en cero
                $data['TotalBalanceAnteriorIngreso'] = 0;
                $data['TotalBalanceAnteriorEgreso']  = 0;
    
                // Mapear resultados
                foreach ($sumQuery as $row) {
                    if ($row->Tipo === 'I') {
                        $data['TotalBalanceAnteriorIngreso'] = $row->total;
                    } elseif ($row->Tipo === 'E') {
                        $data['TotalBalanceAnteriorEgreso'] = $row->total;
                    }
                }
            }
        }
    
        return response()->json($data);
    }
    

    public function store(Request $request)
    {

        DB::beginTransaction();
        try {
            $detalle = (new BhDetalle())->saveData($request);
            DB::commit();
            return  $this->getSumDetalleTipo($request->IdBalanceHidrico, $request->Tipo);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }
    }

    public function getSumDetalleTipo($IdBalanceHidrico, $tipo)
    {

        $data = BhDetalle::where('IdBalanceHidrico', $IdBalanceHidrico)
            ->selectRaw('IdBalanceHidrico,IdParametro,Descripcion, Turno, SUM(Valor) as Total')
            ->whereHas('parametro', function ($q) use ($tipo) {
                $q->where('Tipo', $tipo);
            })
            ->groupBy('IdBalanceHidrico', 'IdParametro', 'Descripcion', 'Turno')
            ->get();

        return BhDetalleParametroResource::collection($data);
    }


    public function destroy(BhDetalle $bHDetalle)
    {

        DB::beginTransaction();
        try {
            //$data = BhDetalle::find($request->IdBhDetalle);
            Auditoria::Agregar(auth()->id(), Auditoria::ELIMINAR, $bHDetalle->IdBhDetalle, $bHDetalle->getTable(), deviceName(), $bHDetalle->toArray());
            $tipo = $bHDetalle->Parametro->Tipo;
            $IdBalanceHidrico = $bHDetalle->IdBalanceHidrico;
            $bHDetalle->delete();
            DB::commit();
            return $this->getSumDetalleTipo($IdBalanceHidrico, $tipo);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }
    }

    public function historial(Request $request)
    {

        $data = BhDetalle::where('IdBalanceHidrico', $request->IdBalanceHidrico)
            ->where('IdParametro', $request->IdParametro)
            ->where('Turno', $request->Turno)
            ->get();

        return BhDetalleResource::collection($data);
    }

    public function detalleParametroDelete(Request $request)
    {

        DB::beginTransaction();
        try {
            $data = BhDetalle::where('IdBalanceHidrico', $request->IdBalanceHidrico)
                ->where('IdParametro', $request->IdParametro)
                ->when($request->Turno, function ($q, $value) {
                    $q->where('Turno', $value);
                });
            //Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $data->IdBhDetalle, $data->getTable(), deviceName(), $data->toArray() );
            $tipo = BalanceHidricoParametro::find($request->IdParametro)->Tipo;
            $IdBalanceHidrico = $request->IdBalanceHidrico;
            $data->delete();
            DB::commit();
            return $this->getSumDetalleTipo($IdBalanceHidrico, $tipo);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }
    }

    public function detalleParametroSave(Request $request)
    {

        DB::beginTransaction();
        try {
            $detalle = (new BhDetalle())->saveIdParametro($request);
            DB::commit();
            return  $this->getSumDetalleTipo($request->IdBalanceHidrico, $request->Tipo);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e, 500);
        }
    }
}
