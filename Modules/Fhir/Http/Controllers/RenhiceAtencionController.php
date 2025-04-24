<?php

namespace Modules\Fhir\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\SIGH\Models\Common\Atencion;

use Modules\ConsultaExterna\Http\Resources\AtencionShowResource;
use Modules\Fhir\Http\Resources\AtencionResource;
use Modules\Fhir\Models\FhirEntity;
use Modules\Fhir\Services\PkFhirService;

class RenhiceAtencionController extends Controller
{
    public function index(Request $request)
    {
        $query = Atencion::with([
            'ServicioEgreso',
            'Paciente',
            'FhirEntity',
        ])
        ->where('IdTipoServicio', $request->IdTipoServicio)
        ->where('EsPacienteExterno', '<>', 1)
        ->where('idEstadoAtencion', '<>', 0)
        ->whereNotNull('IdServicioEgreso')
        ->whereNotNull('IdMedicoEgreso')
        ->whereNotNull('FechaEgreso');

        $query->when($request->FechaEgreso, function ($query, $value) {
            return $query->whereDate('FechaEgreso', $value);
        });

        $query->when($request->IdServicioEgreso, function ($query, $value) {
            return $query->where('IdServicioEgreso', $value);
        });

        $query->when($request->BuscarPor == 'NroCuenta' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->where('IdCuentaAtencion', $request->BuscarTexto);
        });

        $query->when($request->BuscarPor == 'NumeroHistoria' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->whereHas('Paciente', function ($query) use ($request) {
                return $query->where('NroDocumento', $request->BuscarTexto);
            });
        });

        // $query->when($request->BuscarPor == 'ApellidosNombres' && $request->BuscarTexto, function ($query) use ($request) {
        //     return $query->whereHas('Paciente', function ($query) use ($request) {
        //         $ApellidosNombres = str_replace(" ", "", $request->BuscarTexto);
        //         return $query->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$ApellidosNombres%'");
        //     });
        // });

        $data = $query->orderByDesc('FechaEgreso')->orderByDesc('HoraEgreso')->paginate($request->itemsPerPage ?? 10);

        return AtencionResource::collection($data);
    }

    public function show(Atencion $atencion)
    {
        return new AtencionShowResource($atencion);
    }

    public function build(Atencion $atencion, PkFhirService $service)
    {
        $data = $service->build($atencion->IdAtencion);
        return response()->json(["data" => $data]);
    }

    public function register(Atencion $atencion, PkFhirService $service)
    {
        $data = $service->register($atencion->IdAtencion);
        return response()->json(["data" => $data]);
    }

    public function send(Atencion $atencion, PkFhirService $service)
    {
        $data = $service->send($atencion->IdAtencion);
        return response()->json(["data" => $data]);
    }

    public function documents(Request $request, PkFhirService $service)
    {
        $data = $service->documents($request->nroDocumento, $request->size, $request->page);
        return response()->json(["data" => $data]);
    }

    public function ips(string $idBundle, PkFhirService $service)
    {
        $data = $service->ips($idBundle);
        return response()->json(["data" => $data]);
    }
}
