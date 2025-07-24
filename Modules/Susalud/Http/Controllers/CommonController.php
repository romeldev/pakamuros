<?php

namespace Modules\Susalud\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Susalud\Models\Catalogo\Iafas;
use Modules\Susalud\Models\Catalogo\TipoDocumento;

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

    public function getMetaAcreditacionForm($request)
    {
        $data['tiposDocumentos'] = TipoDocumento::where('DE_ESTADO', '1')
            ->get()
            ->map(function ($item) {
                return [
                    'value' => $item->CO_DNICODE,
                    'text' => $item->DE_NOMCORTO,
                ];
            });

        $data['iafas'] = Iafas::where('CO_STATEASOC', '1')
            ->where('HAY_CONVENIO', true)
            ->get()
            ->map(function ($item) {
                return [
                    'value' => $item->CO_IAFASCODE,
                    // 'text' => $item->NO_IAFASNAME,
                    'text' => $item->NO_SHORTNAME,
                ];
            });

        return response()->json($data);
    }

}
