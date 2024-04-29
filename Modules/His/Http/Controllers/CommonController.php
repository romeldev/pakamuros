<?php

namespace Modules\His\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\ConsultaExterna\Models\HisLab;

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

    public function getMetaLabList(){
        $meta['hisLab']       = HisLab::where('Estado','1')->displaySelect();
        return response()->json($meta);
    }
}
