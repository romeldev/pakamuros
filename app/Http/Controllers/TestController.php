<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ReadImport;
use Modules\Common\Models\Establecimiento;

class TestController extends Controller
{
    public function index(Request $request)
    {
        $establecimientos = Establecimiento::all();

        $data = Excel::toCollection(new ReadImport(), base_path('database/seeds/data/MAESTRO_EESS_TMP.xlsx'))[0];

        dd($data);
        
    }
}