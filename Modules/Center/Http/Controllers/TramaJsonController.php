<?php

namespace Modules\Center\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Routing\Controller;
use Modules\Center\Core\Json\TramaJsonBuilder;
use Modules\Center\Services\TramaBuilder;

class TramaJsonController extends Controller
{
    public function bundle(Atencion $atencion)
    {
        $trama = new TramaJsonBuilder($atencion->IdAtencion);

        // return $trama->generatePaciente();
        // return $trama->generateResponsable();
        // return $trama->generateResponsable();
        // return $trama->generateDiagnosticos();
        // return $trama->generateMedicamentos();
        // return $trama->generateSolicitudes();
        // return $trama->generateProcedimientos();
        // return $trama->generateInterconsultas();

        return $trama->generate();





        $trama = TramaBuilder::generate($atencion->IdAtencion, 'json');
        return response()->json($trama);
    }

}