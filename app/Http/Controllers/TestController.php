<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use GuzzleHttp\Client;
use GuzzleHttp\Promise;

class TestController extends Controller
{
    public function index(Request $request)
    {
        dd( config('app.consulta_sis_with_bridge') );
    }
}