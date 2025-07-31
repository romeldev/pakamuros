<?php

namespace Modules\Farmacia\Http\Controllers;

use App\Classes\MPDFClass;
use App\Services\TicketGenerator;
use App\SIGH\Models\Common\Atencion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Http\Requests\DonacionDeleteRequest;
use Modules\Farmacia\Http\Requests\DonacionStoreRequest;
use Modules\Farmacia\Http\Resources\AtencionHojaDevResource;
use Modules\Farmacia\Http\Resources\Donacion\DonacionResource;
use Modules\Farmacia\Http\Resources\Donacion\DonacionShowResource;
use Modules\Farmacia\Models\Donacion;
use Modules\Farmacia\Models\HojaDevolucion;
use Modules\Farmacia\Models\NotaSalida;

class HojaDevolucionController extends Controller
{
    public function index(Request $request)
    {
        $records = $this->getData($request)->paginate($request->per_page ?? 10);
        return DonacionResource::collection($records);
    }

    public function show($salida)
    {
        $salida = NotaSalida::where('MovNumero', $salida)->first();
        $idAlmacen = $salida->idAlmacenOrigen;
        $salida->load([
            'Estado',
            'TipoConcepto',
            'TipoDocumento',
            'Origen',
            'Destino',
            "Detalles.Bien",
            'Donacion.Paciente',
            "Detalles.SaldosLoteView" => function ($q) use ($idAlmacen) {
                $q->where('Cantidad', '>', 0)->where('idAlmacen', $idAlmacen);
            },
        ]);
        return response()->json(DonacionShowResource::make($salida));
    }

    public function store(DonacionStoreRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $salida = Donacion::store($request);
            DB::connection('sigh')->commit();
        } catch (\Throwable $th) {
            DB::connection('sigh')->rollBack();
            return handleThrowable($th);
        }
        return response()->json('Ok', 200);
    }


    public function destroy($movnumero, DonacionDeleteRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $donacion = Donacion::where('movNumero', $movnumero)->first();
            $donacion->load('Movimiento.Detalles');
            $donacion->anular($request);
            DB::connection('sigh')->commit();
        } catch (\Throwable $th) {
            DB::connection('sigh')->rollBack();
            return handleThrowable($th);
        }
        return response()->json('Ok', 200);
    }

    public function export($salida, $formato = 'ticket')
    {
        $salida = NotaSalida::where('MovNumero', $salida)->first();
        $salida->load([
            "Detalles",
            "Origen",
            "Destino",
            "TipoConcepto",
            "Estado",
            "Empleado",
            "TipoDocumento",
        ]);
        $salida->Detalles = $salida->Detalles->sortBy('bien.Nombre');
        if ($formato === 'ticket') {
            $html = view('farmacia::reports.donacion.ticket', compact('salida'))->render();
            //return MPDFClass::makeTicket($html,  70);
            return TicketGenerator::make($html, 80, 90);
        } else {
            $usuarioImprime = getUserAuth()->ApellidosNombres ?? null;
            $mpdf = new MPDFClass(['margin_top' => 22]);
            $mpdf->loadHeaderView('pdf.common.header_landscape'); //farmacia::layouts.oficio.header
            $mpdf->loadView('farmacia::reports.donacion.oficio', compact('salida'));
            if ($usuarioImprime) {
                $mpdf->getMpdf()->SetFooter("| $usuarioImprime |");
            }
            return $mpdf->stream();
        }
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
        isset($request->almacenId) && $query->where(function ($q) use ($request) {
            $q->where('IdAlmacenOrigen', $request->almacenId)
                ->orWhere('IdAlmacenDestino', $request->almacenId);
        });
        isset($request->estadoId) && $query->where('IdEstadoDevolucion', $request->estadoId);
        isset($request->cuentaId) && $query->where('IdCuenta', $request->cuentaId);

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
