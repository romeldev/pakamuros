<?php

namespace Modules\Soporte\Http\Controllers;

use App\Http\Controllers\Controller;
use App\SIGH\Models\Maestra\Impresora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PrinterController extends Controller
{
    public function form(){
        $data['printers'] = Impresora::fetch();
        return response()->json($data);
    }

    public function records()
    {
        $records = Impresora::get();
        $online_data = Impresora::fetch();
        $online_data = collect($online_data);
        foreach ($records as &$printer) {
            $printer->online = false;
            $printer->online_status = 'offline';
            $printer_online = $online_data->where('name', $printer->Conexion)->first();
            if ($printer_online) {
                $printer->online = $printer_online['status'] == 0;
                $printer->online_status = $printer_online['status_text'];
            }
        }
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

    public function destroy(Impresora $printer) {
        $printer->delete();
        return response()->json('Ok');
    }
}
