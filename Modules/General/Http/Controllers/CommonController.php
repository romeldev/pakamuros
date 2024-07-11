<?php

namespace Modules\General\Http\Controllers;

use App\Http\Controllers\Controller;
use App\SIGH\Models\Maestra\Sexo;
use Illuminate\Http\Request;
use Modules\General\Models\DiagnosticoCapitulo;
use Modules\General\Models\DiagnosticoCategoria;
use Modules\General\Models\DiagnosticoGrupo;
use Modules\General\Models\TareaProgramada;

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
        dd($request->file);
    }
}
