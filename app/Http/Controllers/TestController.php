<?php
namespace App\Http\Controllers;

use App\Services\Reniec;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Models\Parametro;

class TestController extends Controller
{
    public function index(Request $request)
    {
        $result = Reniec::consulta('72918104');
        dd($result);
    }
}
