<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CommonController extends Controller
{
    public function index(Request $request)
    {
        switch ($request->service) {
            case "get-meta-kardex":
                return $this->getMetaPacientes($request);
        }
    }

    private function getMetaPacientes(Request $request){

    }
}
