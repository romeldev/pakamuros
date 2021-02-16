<?php

namespace App\Http\Controllers\Mantenimiento;

use App\Http\Controllers\Controller;
use App\Models\Mantenimiento\ARC01;
use App\Models\Mantenimiento\MServicio;
use Illuminate\Http\Request;

class PrestacionSisController extends Controller
{
    public function clonar(Request $request)
    {
        $new_codigo = $request->new_codigo;
        $old_codigo = $request->old_codigo;
        $nombre = $request->nombre;
        $old_servicio =  MServicio::find($old_codigo);
        $olds_arc01 = ARC01::where(['rc01_IdServicio',$old_codigo])->get();
        foreach ($olds_arc01 as $key => $old_arc01) {

        }
    }
}
