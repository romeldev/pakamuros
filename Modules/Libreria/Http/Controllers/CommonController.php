<?php
namespace Modules\Libreria\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Libreria\Models\Etiqueta;

class CommonController extends Controller
{

    public function index(Request $request)
    {
        $func = $request->service;
        try {
            if (!function_exists($func)) {
                return $this->$func($request);
            }
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    private function metaFile(){
        $meta['etiquetas'] = Etiqueta::DisplaySelect();
        return $meta;
    }

}
