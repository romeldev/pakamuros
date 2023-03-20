<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\Models\Common\Alta;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class AltaController extends Controller
{
    public function store(AltaRequest $request)
    {
        DB::beginTransaction();
        try {
            
            DB::commit();
            return response()->json('Datos Guardados!');
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(AltaRequest $request, Alta $alta)
    {
        DB::beginTransaction();
        try {
            
            DB::commit();
            return response()->json('Datos Guardados!');
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function printEpicrisis(Request $request, Alta $alta)
    {
        dd('generar epicrisis');
    }
}
