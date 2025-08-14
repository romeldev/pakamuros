<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Common\Http\Resources\InterconsultaSolicitudShowResource;
use Modules\Common\Models\Interconsulta;

class InterconsultaSolicitudController extends Controller
{
    public function show(Interconsulta $interconsulta)
    {
        return new InterconsultaSolicitudShowResource($interconsulta);
    }
}
