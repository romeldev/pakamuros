<?php

namespace Modules\Center\Http\Controllers;

use Illuminate\Http\Request;
use App\SIGH\Models\Common\Atencion;
use Illuminate\Routing\Controller;
use Modules\Center\Http\Resources\Json\TramaResource;
use Modules\Center\Services\TramaBuilder;

class AtencionController extends Controller
{
    public function buildTrama(Atencion $atencion)
    {
        $trama = TramaBuilder::generate($atencion->IdAtencion, 'json');
        return response()->json($trama);
    }

}