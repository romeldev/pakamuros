<?php

namespace Modules\Imagenologia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ImagenesController extends Controller
{
    public function index(Request $request)
    {
        $details = $request->input('token') ?? '';
        // if (!empty($details)) {
        //     $details = base64_decode($details);
        //     $details = json_decode($details, true);
        //     $details = $details['array'];
        //     $details = json_encode((object)['studies' => $details]);
        // }else{
        //     $details = json_encode((object)['studies' => []]);
        // }
        auditStore('PkmVisor', 'C', 0, $details, false);
        $view = view('imagenologia::imagenes');
        return $view;
    }

}
