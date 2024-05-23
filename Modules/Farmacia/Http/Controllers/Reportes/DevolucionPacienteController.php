<?php

namespace Modules\Farmacia\Http\Controllers\Reportes;

use App\Classes\MPDFClass;
use App\Exports\CommonExport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Farmacia\Http\Resources\DevolucionPacienteResource;
use Modules\Farmacia\Models\MovIngreso;
use Modules\Farmacia\Models\NotaIngreso;

class DevolucionPacienteController extends Controller
{

    public function index(Request $request)
    {
        $records = $this->getData($request)->paginate($request->per_page ?? 10);
        return DevolucionPacienteResource::collection($records);
    }

    public function export(Request $request, $formato)
    {
        ini_set('memory_limit', '-1');
        $filtros = $request->all();
        $data = $this->getData($request, true)->get();
        if ($formato === 'pdf') {
            $mpdf = new MPDFClass(["margin_top" => 22, "format" => "A4"]);
            $mpdf->loadHeaderView('farmacia::layouts.oficio.header');
            $mpdf->loadView('farmacia::reports.devolucion.devolucionPacientePdf', compact('data','filtros'));
            return $mpdf->stream('Devoluciones paciente ' . Carbon::now() . '.pdf');
        } else{
            $resources['records'] = $data;
            $resources['filters'] = $filtros;
            return (new CommonExport())->resources($resources, 'farmacia::reports.devolucion.devolucionPacienteExcel')->download('Devolucion por Pacientes' . Carbon::now() . '.xlsx');
        }
    }

    private function getData($request, $loadDetalles = false): \Illuminate\Database\Eloquent\Builder
    {
        $query = MovIngreso::query()
            ->whereHas('notaIngreso')
            ->whereHas('destino', function ($q) {
                $q->where('idTipoLocales', 'F');
            })
            ->with([
                'empleado',
                'notaIngreso',
                'estado',
                'tipoConcepto',
                'tipoDocumento',
                'origen',
                'destino',
            ])
            ->where('idTipoConcepto', 21)
            ->where('idEstadoMovimiento', 1)
            ->orderBy('FechaCreacion', 'desc');

        if ($loadDetalles) {
            $query->with('detalles.bien');
        }

        isset($request->fechaInicio) && $query->whereDate('fechaCreacion', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('fechaCreacion', '<=', $request->fechaFin);
        isset($request->almacenId) && $query->where('idAlmacenDestino', $request->almacenId);
        isset($request->movNumero) && $query->where('MovNumero', $request->movNumero);
        isset($request->empleadoId) && $query->where('idUsuario', $request->empleadoId);
        isset($request->documentoNumero) && $query->where('DocumentoNumero', $request->documentoNumero);
        isset($request->idCuenta) && $query->whereHas('notaIngreso', function ($q) use ($request) {
            $q->where('idCuentaAtencion', $request->idCuenta);
        });
        isset($request->comprobante) && $query->whereHas('detalles', function ($q) use ($request) {
            $q->where('DocumentoNumero', 'like', "%{$request->comprobante}%");
        });

        return $query;
    }
}
