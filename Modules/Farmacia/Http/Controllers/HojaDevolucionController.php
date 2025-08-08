<?php

namespace Modules\Farmacia\Http\Controllers;

use App\Classes\MPDFClass;
use App\Services\TicketGenerator;
use App\SIGH\Models\Common\Atencion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Http\Requests\DonacionDeleteRequest;
use Modules\Farmacia\Http\Requests\HojaDevolucionStoreRequest;
use Modules\Farmacia\Http\Resources\AtencionHojaDevResource;
use Modules\Farmacia\Http\Resources\HojaDevolucionListResource;
use Modules\Farmacia\Http\Resources\HojaDevolucionShowResource;
use Modules\Farmacia\Models\HojaDevolucion;
use Modules\Farmacia\Models\MotivoDevolucion;
use Modules\Farmacia\Models\NotaSalida;

class HojaDevolucionController extends Controller
{
    public function index(Request $request)
    {
        $records = $this->getData($request)->paginate($request->per_page ?? 10);
        return HojaDevolucionListResource::collection($records);
    }

    public function show(HojaDevolucion $devolucion)
    {
        $devolucion->load([
            'Estado',
            'Paciente',
            'Origen',
            'Destino',
            "Detalles.Producto",
            "Detalles.FuenteFinanciamiento",
            "Detalles.TipoFinanciamiento",
            "Detalles.TipoSalida",
            "Detalles.Producto",
            "Detalles.MotivoDevolucion",
        ]);

        return response()->json(HojaDevolucionShowResource::make($devolucion));
    }

    public function store(HojaDevolucionStoreRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $devolucion = (new HojaDevolucion())->saveData($request);
            DB::connection('sigh')->commit();
        } catch (\Throwable $th) {
            DB::connection('sigh')->rollBack();
            return handleThrowable($th);
        }
        return response()->json('Ok', 200);
    }


    public function destroy(HojaDevolucion $devolucion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $devolucion->anular();
            DB::connection('sigh')->commit();
        } catch (\Throwable $th) {
            DB::connection('sigh')->rollBack();
            return handleThrowable($th);
        }
        return response()->json('Ok', 200);
    }

    public function export(HojaDevolucion $devolucion)
    {
        $motivos = MotivoDevolucion::where('Activo', true)->get();
        $devolucion->load([
            'Estado',
            'Paciente',
            'Origen',
            'Destino',
            "Detalles.Producto",
            "Detalles.FuenteFinanciamiento",
            "Detalles.TipoFinanciamiento",
            "Detalles.TipoSalida",
            "Detalles.Producto",
            "Detalles.MotivoDevolucion",
        ]);
        $mpdf = new MPDFClass(['margin_top' => 22]);
        $mpdf->loadHeaderView('pdf.common.header_landscape');
        $mpdf->loadView('farmacia::reports.hojaDevolucion.oficio', compact('devolucion', 'motivos'));
        return $mpdf->stream();
    }

    private function getData($request): \Illuminate\Database\Eloquent\Builder
    {
        $query = HojaDevolucion::query()
            ->with([
                'Estado',
                'Paciente',
                'Origen',
                'Destino',
            ])
            ->orderBy('FechaDevolucion', 'desc');

        isset($request->fechaInicio) && $query->whereDate('FechaDevolucion', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('FechaDevolucion', '<=', $request->fechaFin);
        isset($request->NroDocumento) && $query->whereHas('Paciente', function ($q) use ($request) {
            $q->where('NroDocumento', $request->NroDocumento);
        });
        isset($request->IdCuenta) && $query->where('IdCuenta', $request->IdCuenta);

        return $query;
    }

    public function atencion(Atencion $atencion)
    {
        $atencion->load([
            'Estado',
            'Cuenta.Estado',
            'SisFua',
            'Origen',
            'Paciente',
            'AtencionCe',
            'TipoServicio',
            'TipoFinanciamiento',
            'FuenteFinanciamiento',
            'MedicoIngreso.Empleado',
            'DatosAdicionales.EstablecimientoOrigen',
            'AtencionEmergencia',
            'ServicioIngreso.PuntoCarga',
            'EstanciaActual.Servicio',
        ]);

        return response()->json(AtencionHojaDevResource::make($atencion));
    }
}
