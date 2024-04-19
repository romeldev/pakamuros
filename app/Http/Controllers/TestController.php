<?php
namespace App\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Refcon\Models\Contrareferencia;
use Modules\Refcon\Services\Reporter;

class TestController extends Controller
{
    public function index(Request $request)
    {
        dd( config('app.consulta_sis_with_bridge') );
    }
}