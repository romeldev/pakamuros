<?php

namespace Modules\ConsultaExterna\Http\Controllers\Odonto;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Modules\ConsultaExterna\Http\Resources\Odonto\TratamientoResource;
use Modules\ConsultaExterna\Models\Odonto\Evaluacion;
use Modules\ConsultaExterna\Models\Odonto\Tratamiento;

class TratamientoController extends Controller
{

    public function records(Evaluacion $evaluacion)
    {
        return TratamientoResource::collection($evaluacion->tratamientos);
    }
}
