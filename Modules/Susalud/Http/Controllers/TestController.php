<?php

namespace Modules\Susalud\Http\Controllers;

use App\Events\AdmisionRegistrada;
use App\SIGH\Models\Common\Atencion;
use Carbon\Carbon;
use Illuminate\Contracts\Routing\Registrar;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Susalud\Jobs\AutorizarAcreditacionJob;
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
        fakeNow('2025-07-29');

        dd('Fake now: '. now()->toDateTimeString());


        $atenciones = Atencion::query()
            ->whereYear('FechaIngreso', '2025')
            ->chunk(1000, function ($atenciones) {
                foreach ($atenciones as $atencion) {
                    $this->acreditacionService->registerFromAtencion($atencion);
                }
            });

        dd('atenciones registradas en el año 2025');



        event(new AdmisionRegistrada(1072355));

        dd('TestController invoked');
        $atenciones = Atencion::query()
            // ->where('idFuenteFinanciamiento', 3)
            ->where('idEstadoAtencion', '<>', 0)
            // ->whereDate('fechaIngreso', '=', '2025-07-02') // 733
            ->whereDate('fechaIngreso', '=', '2025-07-05') // 290
            ->get();

        // dd($atenciones->count() . ' atenciones encontradas');

        foreach ($atenciones as $atencion) {
            $atencion->FechaIngreso = Carbon::createFromFormat('Y-m-d', '2025-07-31');
            $acreditacionSolicitada = $this->acreditacionService->registerFromAtencion($atencion, 4792);
            
            if($acreditacionSolicitada) {
                AutorizarAcreditacionJob::dispatch($acreditacionSolicitada->ID, true);
            }
        }

        dd($atenciones->count() . ' atenciones analizadas');


        


        // paciente sin catalogo en tipo de documento susalud (documento de identidad = Madre: TipoDoc+ DNI+N°Hijo)
        // $acreditacion = $this->acreditacionService->registerFromPaciente(
        //     '10001',
        //     '2025-07-24',
        //     3935,
        // );
        // dd($acreditacion);


        // Atencion con TipoFinanciamiento: 2 = SIS con fecha de atencion 2025-07-31
        // event(new AdmisionRegistrada(1072033));
        

        // Cuenta con TipoFinanciamiento: 1 = Particular

        // event(new AdmisionRegistrada(1069967));

        // $acreditacion = $this->acreditacionService->registerFromAtencion(
        //     1069967,
        // );


        // dd($acreditacion);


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



        
    }

    public function registrarAtencionesDev()
    {

        $atenciones = Atencion::query()
            ->where('idFuenteFinanciamiento', 3)
            ->where('idEstadoAtencion', 1)
            // ->whereDate('fechaIngreso', '=', '2025-07-25')
            ->where(function($query) {
                $query->whereYear('fechaIngreso', '2025')
                    ->whereMonth('fechaIngreso', '07');
            })
            // ->limit(20)
            ->get();
        
        $total = $atenciones->count();
        $count = 0;
        foreach ($atenciones as $atencion) {
            try {
                $acreditacion = $this->acreditacionService->registerFromAtencion($atencion->IdAtencion, 4792);
                if ($acreditacion) {
                    $count++;
                }
            } catch (\Exception $e) {
                \Log::error("Error al registrar acreditación: " . $e->getMessage());
            }
        }
        dd(" {$count}/{$total} solicitudes registradas");
    }
}
