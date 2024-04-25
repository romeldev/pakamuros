<?php

namespace Modules\Epidemio\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\SIGH\Models\Common\Atencion;
use Modules\Epidemio\Http\Resources\Diabetes\AtencionShowResource;

class DiabetesController extends Controller
{
    public function index()
    {
        return [];
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        return view('epidemio::show');
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }

    public function atencion(Request $request)
    {
        $hideFutures = $request->hideFutures;
        $query = Atencion::with([
            'cuenta',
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
            'RecetasServ.Estado',
            'RecetasServ.PuntoCarga',
            'RecetasServ.Detalles.Item',

            'AtencionInterconsultas.InterconsultaDiagnosticos.Diagnostico',

            'medicoIngreso.empleado',
            'tipoServicio',
            'servicioIngreso',
            'datosAdicionales',
        ])
            ->orderBy('FechaIngreso', 'desc')
            ->orderBy('HoraIngreso', 'desc');

        isset($hideFutures) && $hideFutures && $query->whereDate('FechaIngreso', '<=', date('Y-m-d'));
        isset($request->medicoId) && $query->where('IdMedicoIngreso', $request->medicoId);
        isset($request->servicioId) && $query->where('IdServicioIngreso', $request->servicioId);
        isset($request->IdCuentaAtencion) && $query->where('IdCuentaAtencion', $request->IdCuentaAtencion);
        isset($request->hc) && $query->whereHas('paciente', function ($q) use ($request) {
            $q->where('NroHistoriaClinica', $request->hc);
        });
        isset($request->doc) && $query->whereHas('paciente', function ($q) use ($request) {
            $q->where('NroDocumento', $request->doc);
        });
        isset($request->apellidos) && $query->whereHas('paciente', function ($q) use ($request) {
            $condition = "UPPER(CONCAT(ApellidoPaterno,' ',ApellidoMaterno, ' ', PrimerNombre, ' ', SegundoNombre, ' ', TercerNombre))";
            $q->whereRaw("$condition like '%$request->apellidos%'");
        });

        $meta = isset($request->per_page) ? $query->paginate($request->per_page) : $query->get();
        return AtencionShowResource::collection($meta);
    }
}
