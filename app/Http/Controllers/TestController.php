<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{

    public function index(Request $request)
    {

        $pdf = "C:\\Users\\romel\\OneDrive\\Pictures\\ReporteCirujano-1712165325.pdf";

        $sizeOriginal = filesize($pdf);
        $sizeOriginal = $sizeOriginal / 1024;

        $sizeB64 =  ($sizeOriginal / 3) * 4;
        
        $contents = file_get_contents($pdf);
        $contentsB64 = base64_encode($contents);
        $sizeContents = strlen($contentsB64)/1024;

        dd(compact('sizeOriginal', 'sizeB64', 'sizeContents'));
    }
    
 
}
