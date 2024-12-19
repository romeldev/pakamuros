<?php

namespace Modules\Common\Http\Controllers;

use App\Core\PakamurosJar;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class FingerprintController extends Controller
{
    public function viewWsq(Request $request)
    {
        $inputB64 = "";

        $path = "C:/firgerprint/FpMV/bin/demo.png";

        // devolver una imagen al frontend
        return response()->file($path);
    }

    public function wsqToImage(Request $request)
    {
        $inputB64 = $request->input;

        // guardar en un archivo temporal random.bin
        $input = tempnam(sys_get_temp_dir(), 'wsq');
        file_put_contents($input, base64_decode($inputB64));

        $output = tempnam(sys_get_temp_dir(), 'wsq');

        $res = PakamurosJar::exec([
            'wsqToImage', 
            '-i='.$input, 
            '-o='.$output
        ]);


        $outputB64 = base64_encode(file_get_contents($output));

        // eliminar $output
        if(file_exists($input)) unlink($input);
        if(file_exists($output)) unlink($output);

        return response()->json([
            'output' => $outputB64
        ]);
    }
}
