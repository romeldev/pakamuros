<?php

namespace Modules\Susalud\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Modules\Susalud\Http\Resources\AcreditacionResource;
use Modules\Susalud\Models\Acreditacion;
use Modules\Susalud\Services\AcreditacionReportService;
use Modules\Susalud\Services\AcreditacionService;
use Modules\Susalud\Services\AutorizacionService;

class AcreditacionController extends Controller
{
    protected AcreditacionService $acreditacionService;
    protected AcreditacionReportService $acreditacionReportService;
    protected AutorizacionService $autorizacionService;

    public function __construct(AcreditacionService $acreditacionService, AcreditacionReportService $acreditacionReportService, AutorizacionService $autorizacionService)
    {
        $this->acreditacionService = $acreditacionService;
        $this->acreditacionReportService = $acreditacionReportService;
        $this->autorizacionService = $autorizacionService;
    }

    public function index(Request $request)
    {
        $data = Acreditacion::query()
            ->with([
                'Aseguradora',
                'TipoDocumento',
            ])
            ->when($request->buscarPor == 'documento' && $request->buscarTexto, function ($query) use ($request) {
                return $query->where('NRO_DOCUMENTO', $request->buscarTexto);
            })
            ->when($request->buscarPor == 'apellidos' && $request->buscarTexto, function ($query) use ($request) {
                return $query->where('APELLIDOS_NOMBRES', 'like', "%{$request->buscarTexto}%");
            })
            ->when($request->estado && $request->estado !== 'TODOS', function ($query) use ($request) {
                return $query->where('ESTADO', $request->estado);
            })
            ->when($request->fechaAtencion, function ($query, $value) {
                return $query->whereDate('FECHA_ATENCION', $value);
            })
            ->orderBy('CREATED_AT', 'desc')
            ->paginate($request->itemsPerPage ?? 10);

        return AcreditacionResource::collection($data);
    }

    public function show(Acreditacion $acreditacion)
    {
        return new AcreditacionResource($acreditacion);
    }

    public function destroy(Acreditacion $acreditacion)
    {
        $this->acreditacionService->delete($acreditacion);
        return new AcreditacionResource($acreditacion);
    }

    public function reporte(Acreditacion $acreditacion)
    {
        return $this->acreditacionReportService->reporte($acreditacion);
    }

    public function generaAutorizacion(Acreditacion $acreditacion)
    {
        $data = $this->autorizacionService->generate(
            $acreditacion->CO_ASEGURADORA,
            $acreditacion->ID_TIPO_DOCUMENTO,
            $acreditacion->NRO_DOCUMENTO,
        );

        if($data['status']) {
            $acreditacion = $this->acreditacionService->registerResponse(
                $acreditacion->ID,
                $data['resAuth'],
                $data['reqSol']
            );
        }else {
            $acreditacion = $this->acreditacionService->registerError(
                $acreditacion->ID,
                $data['error'],
            );
        }

        return new AcreditacionResource($acreditacion);
    }

    public function vincularPaciente(Request $request, Acreditacion $acreditacion)
    {
        $acreditacion->update([
            'ID_PACIENTE' => $request->idPaciente,
        ]);
        return new AcreditacionResource($acreditacion);
    }
}
