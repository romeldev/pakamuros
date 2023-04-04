<?php

namespace Modules\Soporte\Http\Controllers;

use App\Http\Controllers\Controller;
use App\SIGH\Models\Maestra\Impresora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PrinterController extends Controller
{
    public function form(){
        $data = [];
        $res = Http::get(env('PRINT_SERVER_URL'));
        if($res->ok() && $res->status()==200){
            $data['printers'] = $res->json();
        }else {
            throw new \Exception($res->json());
        }
        return response()->json($data);
    }

    public function records()
    {
        $records = Impresora::get();
        return response()->json($records);
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $record = Impresora::create($data);
        return response()->json($record);
    }

    public function update(Impresora $printer)
    {
        $data = request()->all();
        $printer->update($data);
        return response()->json($printer);
    }
}
