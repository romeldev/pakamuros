<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\EstadoAtencion;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Routing\Controller;
use Modules\CentroQuirurgico\Http\Resources\AtencionPCQXResource;
use Illuminate\Http\Request;


use App\SIGH\Models\Common\Atencion as AtencionCommon; // se agrego
use Modules\ArchivoClinico\Http\Resources\AtencionShowResource; // se agrego



class AtencionController extends Controller
{
    // public function show($id)
    // {
    //     $atencion = Atencion::where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
    //         ->where('IdTipoServicio', TipoServicio::HOSPITALIZACION)
    //         ->has('ProgramacionCqx')
    //         ->findOrFail($id);


    //     $atencion->load([
    //         'ProgramacionCqx.ProgramacionDiagnosticos.Diagnostico',
    //         'ProgramacionCqx.ProgramacionProcedimientos.Procedimiento',
    //         'ProgramacionCqx.ProgramacionProfesionales.Profesional',

    //         // 'ProgramacionCqx.ReporteCirujano.ReporteCirujanoDiagnosticos.Diagnostico',
    //         // 'ProgramacionCqx.ReporteCirujano.ReporteCirujanoProcedimientos.Procedimiento',
    //         // 'ProgramacionCqx.ReporteCirujano.ReporteCirujanoDrenajes.Drenaje',
    //     ]);

    //     return new AtencionPCQXResource($atencion);
    // }
    // public function show($id)
    // {
    //     $atencion = Atencion::where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
    //      // ->where('IdTipoServicio', TipoServicio::EMERGENCIA, TipoServicio::EMERGENCIA_OBS, TipoServicio::HOSPITALIZACION)
    //     ->where('IdTipoServicio',TipoServicio::HOSPITALIZACION)
    //         ->has('ProgramacionCqx')
    //         ->findOrFail($id);
    //     return new AtencionPCQXResource($atencion);
    // }
    public function show($id)
    {
        // dd('hola show');
        $atencion = Atencion::findOrFail($id); // Quita los filtros por ahora

        return new AtencionPCQXResource($atencion);
    }



    public function atencion(AtencionCommon $atencion)
    {
        $atencion->load([
            'Estancias',
            'Estancias.Servicio',
            'Estancias.Diagnostico',
            'Estancias.MedicoRecibe.Empleado',
            'Estancias.MedicoEnvia.Empleado',
            'Estancias.Cama',
            'Estancias.Cama.ServicioPropietario',
            'Estancias.Cama.ServicioUbicacionActual',
            'Estancias.Cama.TipoCama',
            'Estancias.Cama.EstadoCama',

            'AtencionDiagnosticos',
            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx',
            'AtencionDiagnosticos.OrdenDx',

            'RecetasFarm',
            'RecetasFarm.Estado',
            'RecetasFarm.PuntoCarga',
            'RecetasFarm.Detalles.Item',

            'RecetasServ',
            'RecetasServ.OrdenLab',
            'RecetasServ.Estado',
            'RecetasServ.PuntoCarga',
            'RecetasServ.Detalles.Item',

            'AtencionInterconsultas.InterconsultaDiagnosticos.Diagnostico',
            'atencionInterconsultas',
        ]);
        auditSIGH($atencion, 'C');
        return new AtencionShowResource($atencion);
    }
}
