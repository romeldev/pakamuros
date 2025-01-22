<?php

namespace Modules\General\Http\Controllers;

use App\Http\Controllers\Controller;
use App\SIGH\Models\Maestra\Sexo;
use Illuminate\Http\Request;
use Modules\General\Models\DiagnosticoCapitulo;
use Modules\General\Models\DiagnosticoCategoria;
use Modules\General\Models\DiagnosticoGrupo;
use Modules\General\Models\TareaProgramada;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ReadImport;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Modules\Common\Events\RegenerarCodigoSigaEvent;
use Modules\Common\Models\TipoDiagnostico;

use Modules\His\Models\HisTipoActividad;

class CommonController extends Controller
{
    public function index(Request $request)
    {
        $func = $request->service;
        try {
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    private function getMetaDiagnosticoForm(Request $request)
    {
        $data['sexos'] = Sexo::displaySelect();
        $data['capitulos'] = DiagnosticoCapitulo::displaySelect();
        $data['grupos'] = DiagnosticoGrupo::displaySelect();
        $data['categorias'] = DiagnosticoCategoria::displaySelect();
        // $data['TipoDiag'] = TipoDiagnostico::displaySelect();
        $data['tiposActividad'] = HisTipoActividad::displaySelect();
        return response()->json($data);
    }

    private function getMetaTareaProgramadaForm(Request $request)
    {
        $meta['commands'] = array_values((new TareaProgramadaController())->listsCommand()->toArray());
        $meta['days'] = collect(TareaProgramada::DIAS)->map(function ($item, $key) {
            return ['value' => $key, 'text' => $item];
        })->values();

        return response()->json($meta);
    }

    public function regularizarCodigosSiga(Request $request)
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:xlsx,xls',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $hojas = Excel::toCollection(new ReadImport(), $request->file('file'));
        $records = $hojas[0];
        $records = collect($records)->where('cod_sismed', '!=', null);
        // $codigos = $records->pluck('cod_sismed');
        // $parts = $codigos->chunk(1500);
        // $insumos = collect();
        // foreach ($parts as $part) {
        //     $temp = CatalogoBienInsumo::whereIn('Codigo', $part)->get();
        //     $insumos = $insumos->merge($temp);
        // }
        $fixed = collect();
        $total = $records->count();
        foreach ($records as $key => $record) {
            // $insumo = $insumos->where('Codigo',  $record['cod_sismed'])->first();
            $insumo = CatalogoBienInsumo::whereCodigoFmt($record['cod_sismed'])->first();
            if (empty($insumo)) continue;
            if ($insumo->CodigoSiga != $record['codigo_siga']) {
                $fixed->push($record);
            }
            $insumo->CodigoSiga = $record['codigo_siga'];
            $insumo->save();
            $progreso = floor((($key + 1) / $total) * 100);
            event(new RegenerarCodigoSigaEvent($progreso));
        }

        return response()->json($fixed);
    }
}
