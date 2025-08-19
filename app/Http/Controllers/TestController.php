<?php
namespace App\Http\Controllers;

use Modules\Firma\Http\Controllers\FirmaController;

class TestController extends Controller
{
    public function index()
    {
        $firmaController = new FirmaController();

        // $contents = $firmaController->getContentsFromUrl('https://demo.pakamuros.pe/pdf/sample.pdf');
        $contents = $firmaController->getContentsFromUrl('https://pdfobject.com/pdf/sample.pdf');

    }   

}
