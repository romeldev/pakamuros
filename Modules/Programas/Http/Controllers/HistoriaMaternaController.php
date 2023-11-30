<?php

namespace Modules\Programas\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Programas\Http\Requests\HistoriaMaternaBasalesRequest;
use Modules\Programas\Http\Requests\HistoriaMaternaFiliacionRequest;
use Modules\Programas\Http\Resources\HistoriaMaternaResource;
use Modules\Programas\Models\HistoriaMaterna;

class HistoriaMaternaController extends Controller
{
    public function updateFiliacionAntecedentes(HistoriaMaternaFiliacionRequest $request, HistoriaMaterna $historiaMaterna)
    {
        $historiaMaterna->saveFiliacionAntecedentes($request);
        return new HistoriaMaternaResource($historiaMaterna);
    }

    public function updateDatosBasales(HistoriaMaternaBasalesRequest $request, HistoriaMaterna $historiaMaterna)
    {
        $historiaMaterna->saveDatosBasales($request);
        return new HistoriaMaternaResource($historiaMaterna);
    }
}
