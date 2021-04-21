<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class CacheController extends Controller
{
    public function clear()
    {
        try {
            Artisan::call('cache:clear');
            //Cache::forget('OL.ExamePlantillaListarSelect');
            //Cache::flush();
        } catch (\Throwable $th) {
            return ['status'=>500,'message'=>$th->getMessage()];
        }
        return ['status'=>200,'message'=>'Cache limpiada con exito'];
    }

    public function phpInfo()
    {
        return phpinfo();
    }
}
