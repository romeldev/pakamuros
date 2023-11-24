<?php

namespace Modules\Programas\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Programas\Http\Resources\ControlGestanteResource;
use Modules\Programas\Models\Control;

class ControlGestanteController extends Controller
{

    public function updateFiliacionAntecedentes(Request $request, Atencion $atencion)
    {
        $control = Control::updateOrCreate(
            [ ['IdAtencion',  $atencion->IdAtencion]],
            ['IdAtencion' => $atencion->IdAtencion]
        );

        $control->ControlGestante->saveFiliacionAntecedentes($request);

        return new ControlGestanteResource($control->ControlGestante);
    }

    public function updateDatosBasales(Request $request, Atencion $atencion)
    {
        $control = Control::updateOrCreate(
            [ ['IdAtencion',  $atencion->IdAtencion]],
            ['IdAtencion' => $atencion->IdAtencion]
        );

        $control->ControlGestante->saveDatosBasales($request);

        return new ControlGestanteResource($control->ControlGestante);
    }

    public function updateControlPrenatal(Request $request, Atencion $atencion)
    {
        $control = Control::updateOrCreate(
            [ ['IdAtencion',  $atencion->IdAtencion]],
            ['IdAtencion' => $atencion->IdAtencion]
        );

        $control->ControlGestante->saveControlPrenatal($request);

        return new ControlGestanteResource($control->ControlGestante);
    }
}
