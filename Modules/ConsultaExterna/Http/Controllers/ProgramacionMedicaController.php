<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ConsultaExterna\Http\Resources\ProgramacionMedicaResource;
use Modules\ConsultaExterna\Models\ProgramacionMedica;

class ProgramacionMedicaController extends Controller
{
    public function show(ProgramacionMedica $programacionMedica)
    {
        return new ProgramacionMedicaResource($programacionMedica);
    }
}
