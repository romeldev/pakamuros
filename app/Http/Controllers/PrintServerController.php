<?php

namespace App\Http\Controllers;

use App\Http\Requests\PrintServerRequest;
use App\SIGH\Models\Maestra\Impresora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PrintServerController extends Controller
{
    // public function print(Request $request)
    public function print(PrintServerRequest $request)
    {
        $impresora = Impresora::firstWhere('Nombre', $request->PrintName);
        $printed = $impresora->send($request->Url);
        return response()->json(['printed' => $printed]);
    }
}
