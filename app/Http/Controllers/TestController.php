<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Refcon\Models\Contrareferencia;

class TestController extends Controller
{
    public function index(Request $request)
    {
        $contrareferencia = new Contrareferencia();


        dd($contrareferencia->toArray());
    }
}