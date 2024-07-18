<?php

namespace Modules\Farmacia\Http\Controllers;

use App\Classes\MPDFClass;
use App\Services\TicketGenerator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Http\Requests\IntervSanitariaDeleteRequest;
use Modules\Farmacia\Http\Requests\IntervSanitariaStoreRequest;
use Modules\Farmacia\Http\Resources\IntervSanitaria\IntervSanitariaResource;
use Modules\Farmacia\Http\Resources\IntervSanitaria\IntervSanitariaShowResource;
use Modules\Farmacia\Models\NotaSalida;
use Modules\Farmacia\Models\Programa;

class IntervencionSanitariaController extends Controller
{
    public function __construct()
    {
        //lock saldos on store and destroy
        $this->middleware('farm.input.request:intervSanitaria,api', ['only' => ['store', 'destroy']]);
    }

    public function index(Request $request)
    {
        $records = $this->getData($request)->paginate($request->per_page ?? 10);
        return IntervSanitariaResource::collection($records);
    }

    public function show(Programa $programa)
    {
        $idAlmacen = $programa->Movimiento->idAlmacenOrigen;
        $programa->load([
            'Movimiento.Estado',
            'Movimiento.TipoConcepto',
            'Movimiento.TipoDocumento',
            "Movimiento.Detalles.Bien",
            "Movimiento.Detalles.SaldosLoteView" => function ($q) use ($idAlmacen) {
                $q->where('Cantidad', '>', 0)->where('idAlmacen', $idAlmacen);
            },
        ]);
        return response()->json(IntervSanitariaShowResource::make($programa));
    }

    public function store(IntervSanitariaStoreRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $salida = Programa::store($request);
            DB::connection('sigh')->commit();
        } catch (\Throwable $th) {
            DB::connection('sigh')->rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
        return response()->json('Ok', 200);
    }

    public function destroy(Programa $programa, IntervSanitariaDeleteRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $programa->load('Movimiento.Detalles');
            $programa->anular($request);
            DB::connection('sigh')->commit();
        } catch (\Throwable $th) {
            DB::connection('sigh')->rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
        return response()->json('Ok', 200);
    }

    public function export($salida, $formato = '70')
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
            $html = view('farmacia::reports.IntervSanitaria.ticket', compact('salida'))->render();
            //return MPDFClass::makeTicket($html,  70);
            return TicketGenerator::make($html, 80, 90);
        } else {
            $usuarioImprime = getUserAuth()->ApellidosNombres ?? null;
            $mpdf = new MPDFClass(['margin_top' => 22]);
            $mpdf->loadHeaderView('pdf.common.header_landscape'); //farmacia::layouts.oficio.header
            $mpdf->loadView('farmacia::reports.IntervSanitaria.oficio', compact('salida'));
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
                $q->where('idTipoLocales', 'F');
            })
            ->where('idTipoConcepto', 16)
            ->whereHas('programa')
            ->with([
                'estado',
                'tipoConcepto',
                'tipoDocumento',
                'origen',
                'destino',
                'programa.paciente',
            ])
            ->orderBy('FechaCreacion', 'desc');

        isset($request->fechaInicio) && $query->whereDate('fechaCreacion', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('fechaCreacion', '<=', $request->fechaFin);
        isset($request->almacenId) && $query->where('idAlmacenOrigen', $request->almacenId);
        isset($request->movNumero) && $query->where('MovNumero', $request->movNumero);
        isset($request->documentoNumero) && $query->whereNroDocumento($request->documentoNumero);

        return $query;
    }
}
