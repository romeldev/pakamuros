<?php
namespace App\Http\Controllers;

use App\Services\Reniec;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\User;
use Modules\Common\Models\Identidad;

class TestController extends Controller
{
    public function index(Request $request){

        $this->searchReniec();
    }

    public function searchReniec()
    {
        $res = Reniec::search('72918104');

        dd($res);
    }
    
}
