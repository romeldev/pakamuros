<?php

namespace Modules\Farmacia\Http\Controllers;

use App\Classes\MPDFClass;
use App\Services\TicketGenerator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Http\Requests\NotaSalidaRequest;
use Modules\Farmacia\Http\Resources\NotaSalida\NotaSalidaResource;
use Modules\Farmacia\Http\Resources\NotaSalida\NotaSalidaShowResource;
use Modules\Farmacia\Models\NotaSalida;

class NotaSalidaAlmController extends Controller
{
    public function __construct()
    {
        //lock saldos on store and destroy
        $this->middleware('farm.input.request:notaSalida,api', ['only' => ['store', 'destroy']]);
    }

    public function index(Request $request)
    {
        $records = $this->getData($request)->paginate($request->per_page ?? 10);
        return NotaSalidaResource::collection($records);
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
            "Detalles.SaldosLoteView" => function ($q) use ($idAlmacen) {
                $q->where('Cantidad', '>', 0)->where('idAlmacen', $idAlmacen);
            },
        ]);
        return response()->json(NotaSalidaShowResource::make($salida));
    }

    public function store(NotaSalidaRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $salida = NotaSalida::store($request);
            DB::connection('sigh')->commit();
        } catch (\Throwable $th) {
            DB::connection('sigh')->rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
        return response()->json('Ok', 200);
    }

    public function destroy($salida, Request $request)
    {
        $salida = NotaSalida::where('MovNumero', $salida)->first();
        DB::connection('sigh')->beginTransaction();
        try {
            $salida->load('Detalles');
            $salida->anular($request);
            DB::connection('sigh')->commit();
        } catch (\Throwable $th) {
            DB::connection('sigh')->rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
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
            $html = view('farmacia::reports.notaSalida.ticket', compact('salida'))->render();
            //return MPDFClass::makeTicket($html,  $formato);
            return TicketGenerator::make($html, 80, 90);
        } else {
            $usuarioImprime = getUserAuth()->ApellidosNombres ?? null;
            $mpdf = new MPDFClass(['margin_top' => 22]);
            $mpdf->loadHeaderView('pdf.common.header_landscape'); //farmacia::layouts.oficio.header
            $mpdf->loadView('farmacia::reports.notaSalida.oficio', compact('salida'));
            if ($usuarioImprime) {
                $mpdf->getMpdf()->SetFooter("| $usuarioImprime |");
            }
            return $mpdf->stream();
        }
    }

    private function getData($request): \Illuminate\Database\Eloquent\Builder
    {
        $query = NotaSalida::query()
            ->whereHas('origen', function ($q) {
                $q->where('idTipoLocales', 'A');
            })
            ->whereNotIn('idTipoConcepto', [10, 13, 14, 15, 16, 17, 25, 23])
            ->with([
                'estado',
                'tipoConcepto',
                'tipoDocumento',
                'origen',
                'destino',
            ])
            ->orderBy('FechaCreacion', 'desc');

        isset($request->fechaInicio) && $query->whereDate('fechaCreacion', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('fechaCreacion', '<=', $request->fechaFin);
        isset($request->almacenId) && $query->where('idAlmacenOrigen', $request->almacenId);
        isset($request->movNumero) && $query->where('MovNumero', $request->movNumero);
        isset($request->conceptoId) && $query->where('idTipoConcepto', $request->conceptoId);
        isset($request->documentoNumero) && $query->whereNroDocumento($request->documentoNumero);
        isset($request->comprobante) && $query->whereHas('detalles', function ($q) use ($request) {
            $q->where('DocumentoNumero', 'like', "%{$request->comprobante}%");
        });

        return $query;
    }
}
