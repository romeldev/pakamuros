<?php

namespace Modules\Center\Http\Controllers;

use Illuminate\Http\Request;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\EstadoAtencion;
use Illuminate\Routing\Controller;
use Modules\Center\Events\AtencionFinalizada;
use Modules\Center\Http\Resources\AtencionTramaJsonResource;
use Modules\Center\Listeners\SaveTramaJson;
use Modules\Center\Listeners\SendTramaJson;
use Modules\Center\Models\TramaJson;
use Modules\Center\Services\TramaJsonBuilder;

class TramaJsonController extends Controller
{
    public function atenciones(Request $request)
    {
        $data = Atencion::query()
            ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->where('FechaEgreso', '<>', null)
            ->when($request->IdTipoServicio, function($query, $value){
                $query->where('IdTipoServicio', $value);
            })
            ->when($request->IdServicio, function($query, $value){
                $query->where('IdServicioEgreso', $value);
            })
            ->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function($query) use($request){
                return $query->where('IdCuentaAtencion', $request->BuscarTexto);
            })
            ->when($request->BuscarPor=='NumeroHistoria' && $request->BuscarTexto, function($query) use($request){
                return $query->whereHas('Paciente', function($query) use($request){
                    return $query->where('NroDocumento', $request->BuscarTexto);
                });
            })
            ->when($request->BuscarPor=='ApellidosNombres' && $request->BuscarTexto, function($query) use($request){
                return $query->whereHas('Paciente', function($query) use($request){
                    $ApellidosNombres = str_replace(" ", "", $request->BuscarTexto);
                    return $query->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$ApellidosNombres%'");
                });
            })

            ->when($request->Estado != 'N' && $request->Estado, function($query) use($request) {
                $value = $request->Estado;
                $query->whereHas('TramaJson', function($query) use ($value){
                    $query->where('IdEstado', $value);
                });
            })
            ->when($request->Estado == 'N', function($query) {
                $query->doesntHave('TramaJson');
            })

            ->orderBy('FechaEgreso', 'desc')
            ->paginate($request->itemsPerPage?? 10)
            ;

        return AtencionTramaJsonResource::collection($data);
    }

    public function bundle(Atencion $atencion)
    {
        $trama = new TramaJsonBuilder($atencion->IdAtencion);
        // return $trama->generateResponsable();
        // return $trama->generateResponsable();
        // return $trama->generateDiagnosticos();
        // return $trama->generateMedicamentos();
        // return $trama->generateSolicitudes();
        // return $trama->generateProcedimientos();
        // return $trama->generateInterconsultas();

        return $trama->generate();
    }

    public function show(Atencion $atencion)
    {
        return new AtencionTramaJsonResource($atencion);
    }

    public function send(Atencion $atencion)
    {
        $evento = new AtencionFinalizada($atencion);

        // Ejecutar SaveTramaJson
        $saveTramaListener = new SaveTramaJson();
        $saveTramaListener->handle($evento);

        $sendTramaListener = new SendTramaJson();
        $sendTramaListener->handle($evento);


        return new AtencionTramaJsonResource($atencion);
    }
}