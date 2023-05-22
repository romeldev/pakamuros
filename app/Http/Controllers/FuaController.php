<?php

namespace App\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class FuaController extends Controller
{
    public function print(Atencion $atencion) {
        return view('reports.fua.index', compact('atencion'));
    }
}
