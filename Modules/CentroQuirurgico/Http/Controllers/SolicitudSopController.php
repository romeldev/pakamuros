<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\CentroQuirurgico\Http\Resources\SolicitudSopInfoResource;
use Modules\CentroQuirurgico\Models\SOPSolicitud;

class SolicitudSopController extends Controller
{
    public function show(SOPSolicitud $solicitudSop)
    {
        return new SolicitudSopInfoResource($solicitudSop);
    }

    
}
