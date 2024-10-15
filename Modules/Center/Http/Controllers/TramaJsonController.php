<?php

namespace Modules\Center\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Routing\Controller;
use Modules\Center\Core\Json\TramaJson;
use Modules\Center\Services\TramaBuilder;

class TramaJsonController extends Controller
{
    public function bundle(Atencion $atencion)
    {
        $atencion->load([
            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx',

            'RecetasFarm.Detalles.RecetaFarm.Medico.Empleado',
            'RecetasFarm.Detalles.Item',
            'RecetasFarm.Detalles.Via',

            'RecetasServ.Detalles.RecetaServ.Medico.Empleado',
            'RecetasServ.Detalles.Item',

            'Procedimientos.Producto',
            'Procedimientos.Diagnostico',
            'Procedimientos.Responsable',

            'AtencionInterconsultas.MotivoInterconsulta',
            'AtencionInterconsultas.MedicoSolicitante.Empleado',
            'AtencionInterconsultas.InterconsultaDiagnosticos.Diagnostico',
            'AtencionInterconsultas.MotivoInterconsulta',
        ]);

        $trama = new TramaJson($atencion);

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