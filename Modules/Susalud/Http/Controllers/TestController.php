<?php

namespace Modules\Susalud\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Modules\Susalud\Services\AcreditacionService;
use Modules\Susalud\Services\MigrateService;

class TestController extends Controller
{
    protected AcreditacionService $acreditacionService;

    public function __construct(AcreditacionService $acreditacionService)
    {
        $this->acreditacionService = $acreditacionService;
    }

    public function __invoke(Request $request)
    {
        // cuenta sis: 1060141 
        // $acreditacion = $this->acreditacionService->registerFromAtencion(1060141, auth()->id());

        // cuenta saludpol: 451041
        // $acreditacion = $this->acreditacionService->registerFromAtencion(451041, auth()->id());

        // cuenta essalud: 393273
        // $acreditacion = $this->acreditacionService->registerFromAtencion(393273, auth()->id());
        // dd($acreditacion);



        $atenciones = Atencion::where('idFuenteFinanciamiento', 3)
            ->where('idEstadoAtencion', 1)
            ->whereDate('fechaIngreso', '=', '2025-07-18')
            // ->limit(20)
            ->get();
        // dd($atenciones->count());

        foreach ($atenciones as $atencion) {
            $this->acreditacionService->registerFromAtencion($atencion->IdAtencion, 4792);
        }
        dd('solicitudes registradas!');
    }


}
