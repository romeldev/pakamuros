<?php

namespace Modules\Susalud\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Susalud\Http\Requests\BuscarPacientesRequest;
use Modules\Susalud\Http\Requests\ConsultaPacienteRegafiRequest;
use Modules\Susalud\Http\Requests\ConsultaRegafiAseguradoRequest;
use Modules\Susalud\Http\Resources\BuscarPacienteResource;
use Modules\Susalud\Services\PacienteService;
use Modules\Susalud\Services\Siteds\ConsultaPacienteRegafiService;

class SusaludController extends Controller
{
    // consulta un paciente desde el registro de afiliados por numero de doucmento
    public function consultaPacienteRegafi(ConsultaPacienteRegafiRequest $request, ConsultaPacienteRegafiService $service)
    {
        $paciente =  $service->consultar($request->toArray());

        if (!$paciente) {
            return response()->json(['message' => 'Paciente no encontrado'], 404);
        }

        return response()->json([
            'data' => $paciente,
            'message' => 'Paciente encontrado exitosamente'
        ]);
    }

    public function consultaAseguradoRegafi(ConsultaRegafiAseguradoRequest $request, ConsultaPacienteRegafiService $service)
    {
        $regafi =  $service->findByDocumentoAndIafas(
            $request->tiDocumento,
            $request->nuDocumento,
            $request->coAseguradora
        );

        return response()->json([
            'data' => $regafi,
        ]);
    }

    public function buscarPacientes(BuscarPacientesRequest $request, PacienteService $service)
    {
        $query = null;
        if($request->filtro === 'documento') {
            $query = $service->allByDocumento($request->texto, null);
        }

        if($request->filtro === 'apellidos') {
            $query = $service->allByApellidosNombres($request->texto);
        }

        if($query) {
            $data = $query->with([
                'DocIdentidad',
                'Sexo',
            ])
            
            ->paginate($request->get('itemsPerPage', 10));

            return BuscarPacienteResource::collection($data);
        }
        
    }
}
