<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Firma\Services\Signature;

class TestController extends Controller
{
    public function index(Request $request)
    {
        $pdf = "C:\\Users\\romel\\Desktop\\182f0c7c-cf8a-4843-9feb-3ca7977163ef.pdf";


        $content = file_get_contents($pdf);

        $dom = new \DOMDocument();
        $dom->loadXML($content);

        dd($dom);


        $xpath = new \DOMXPath($dom);
        $nodes = $xpath->query('//Signature');

        dd($nodes);

    }
}
