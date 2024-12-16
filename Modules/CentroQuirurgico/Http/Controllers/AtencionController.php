<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\EstadoAtencion;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Routing\Controller;
use Modules\CentroQuirurgico\Http\Resources\AtencionPCQXResource;

class AtencionController extends Controller
{
    public function show($id)
    {
        $atencion = Atencion::where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->where('IdTipoServicio', TipoServicio::HOSPITALIZACION)
            ->has('ProgramacionCqx')
            ->findOrFail($id);


        $atencion->load([
            'ProgramacionCqx.ProgramacionDiagnosticos.Diagnostico',
            'ProgramacionCqx.ProgramacionProcedimientos.Procedimiento',
            'ProgramacionCqx.ProgramacionProfesionales.Profesional',

            // 'ProgramacionCqx.ReporteCirujano.ReporteCirujanoDiagnosticos.Diagnostico',
            // 'ProgramacionCqx.ReporteCirujano.ReporteCirujanoProcedimientos.Procedimiento',
            // 'ProgramacionCqx.ReporteCirujano.ReporteCirujanoDrenajes.Drenaje',
        ]);

        return new AtencionPCQXResource($atencion);
    }
}
