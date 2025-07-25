<?php

namespace Modules\Susalud\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Susalud\Services\AcreditacionService;

class TestController extends Controller
{
    protected AcreditacionService $acreditacionService;

    public function __construct(AcreditacionService $acreditacionService)
    {
        $this->acreditacionService = $acreditacionService;
    }

    public function __invoke(Request $request)
    {

        // paciente sin catalogo en tipo de documento susalud (documento de identidad = Madre: TipoDoc+ DNI+N°Hijo)
        // $acreditacion = $this->acreditacionService->registerFromPaciente(
        //     '10001',
        //     '2025-07-24',
        //     3935,
        // );

        // Cuenta de paciente con codigo invalido en susalud (DocIdentidad = Cedula)
        // $acreditacion = $this->acreditacionService->registerFromAtencion(
        //     1016635,
        // );


        // $acreditacion = $this->acreditacionService->registerRequest(
        //     '10001',
        //     '2025-07-24',
        //     '1',
        //     '72918104',
        //     'DIAZ',
        //     'RAMOS',
        //     'ROMEL HAMMERLIN',
        //     null,
        //     null
        // );

        // $acreditacion = $this->acreditacionService->registerRequest(
        //     '10001',
        //     '2025-07-24',
        //     '1',
        //     '72918104',
        //     'DIAZ',
        //     'RAMOS',
        //     'ROMEL HAMMERLIN',
        //     '79155',
        //     '4792'
        // );

        // $acreditacion = $this->acreditacionService->registerFromPaciente(
        //     '10001',
        //     '2025-07-24',
        //     79155,
        //     4792,
        //     2
        // );

        // $acreditacion = $this->acreditacionService->registerFromAtencion(
        //     1072033 // consulta externa
        // );

        // $acreditacion = $this->acreditacionService->registerFromAtencion(
        //     1072265 // emergencia
        // );
        
        // $acreditacion = $this->acreditacionService->registerFromAtencion(
        //     1072266, // hospitalizacion,
        //     null,
        //     5
        // );

        // dd('ok');



        // cuenta sis: 1060141 
        // $acreditacion = $this->acreditacionService->registerFromAtencion(1060141, auth()->id());

        // cuenta saludpol: 451041
        // $acreditacion = $this->acreditacionService->registerFromAtencion(451041, auth()->id());

        // cuenta essalud: 393273
        // $acreditacion = $this->acreditacionService->registerFromAtencion(393273, auth()->id());
        // dd($acreditacion);



        $atenciones = Atencion::query()
            // ->where('idFuenteFinanciamiento', 3)
            ->where('idEstadoAtencion', 1)
            ->whereDate('fechaIngreso', '=', '2025-07-25')
            // ->limit(20)
            ->get();

        foreach ($atenciones as $atencion) {
            $this->acreditacionService->registerFromAtencion($atencion->IdAtencion, 4792);
        }
        dd('solicitudes registradas!');
    }
}
