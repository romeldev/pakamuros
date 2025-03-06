<?php

namespace Modules\Farmacia\Http\Controllers;

use App\Classes\MPDFClass;
use App\Services\TicketGenerator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Http\Requests\NotaIngresoStoreRequest;
use Modules\Farmacia\Http\Resources\NotaIngreso\NotaIngresoResource;
use Modules\Farmacia\Http\Resources\NotaIngreso\NotaIngresoShowResource;
use Modules\Farmacia\Models\MovIngreso;
use Modules\Farmacia\Models\NotaIngreso;

class NotaIngresoController extends Controller
{
    public function __construct()
    {
        //lock saldos on store and destroy
        // $this->middleware('pk.permissions:can,NI,Agregar', ['only' => ['store']]);
        // $this->middleware('pk.permissions:can,NI,Modificar', ['only' => ['update']]);
        // $this->middleware('pk.permissions:can,NI,Eliminar', ['only' => ['delete']]);
        // $this->middleware('pk.permissions:can,NI,Consultar', ['only' => ['index']]);
        $this->middleware('farm.input.request:notaIngreso,api', ['only' => ['store', 'destroy']]);
    }

    public function index(Request $request)
    {
        $records = $this->getData($request)->paginate($request->per_page ?? 10);
        return NotaIngresoResource::collection($records);
    }

    public function show($ingreso)
    {
        $ingreso = MovIngreso::where('MovNumero', $ingreso)->first();
        $idAlmacen = $ingreso->idAlmacenDestino;
        request()->merge(['idAlmacen' => $idAlmacen]);
        $ingreso->load([
            'notaIngreso.atencion.cuenta',
            'notaIngreso.comprobante',
            'estado',
            'tipoConcepto',
            'tipoDocumento',
            'origen',
            'destino',
            // 'detalles.bien',
            // "detalles.SaldosLoteView" => function ($q) use ($idAlmacen) {
            //     $q->where('Cantidad', '>', 0)->where('idAlmacen', $idAlmacen);
            // },
        ]);
        return response()->json(NotaIngresoShowResource::make($ingreso));
    }

    public function fix()
    {
        $all = \Modules\Farmacia\Models\SaldoDetallado::whereNull('RegistroSanitario')->limit(100)->get();
        // dd($all->toArray());
        foreach ($all as $saldo) {
            $reg = \Modules\Farmacia\Models\RegistroSanitarioView::where('IdProducto', $saldo->idProducto)
                ->whereLote($saldo->Lote)
                ->whereDate('FechaVencimiento', $saldo->FechaVencimiento->format('Y-m-d'))
                ->where('IdTipoSalidaBienInsumo', $saldo->IdTipoSalidaBienInsumo)
                ->first();
            // dd($reg->toArray(), $saldo->toArray());
            if (empty($reg)) {
                $saldo->RegistroSanitario = $reg->RegistroSanitario;
                $saldo->save();
            } else {
                $saldo->RegistroSanitario = 'S/R';
                $saldo->save();
            }
        }
        return response()->json('Ok', 200);
    }

    public function store(NotaIngresoStoreRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $ingreso = NotaIngreso::store($request);
            DB::connection('sigh')->commit();
        } catch (\Throwable $th) {
            DB::connection('sigh')->rollBack();
            return handleThrowable($th);
        }
        return response()->json('Ok', 200);
    }

    public function destroy(NotaIngreso $ingreso, Request $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $ingreso->load('Movimiento.Detalles');
            $ingreso->anular($request);
            DB::connection('sigh')->commit();
        } catch (\Throwable $th) {
            DB::connection('sigh')->rollBack();
            return handleThrowable($th);
        }
        return response()->json('Ok', 200);
    }

    public function export(NotaIngreso $ingreso, $formato = 'ticket')
    {
        $ingreso->load([
            "Movimiento.Detalles",
            "Movimiento.Origen",
            "Movimiento.Destino",
            "Movimiento.TipoDocumento",
            "Atencion.Cuenta",
        ]);
        $ingreso->Movimiento->Detalles = $ingreso->Movimiento->Detalles->sortBy('bien.Nombre');
        if ($formato === 'ticket') {
            $html = view('farmacia::reports.notaIngreso.ticket', compact('ingreso'))->render();
            if (strlen($html) > ini_get('pcre.backtrack_limit')) {
                ini_set('pcre.backtrack_limit', strlen($html) + 1000);
            }
            return TicketGenerator::make($html, 80, 90);
        } else {
            $usuarioImprime = getUserAuth()->ApellidosNombres ?? null;
            $mpdf = new MPDFClass(['margin_top' => 28]);
            $mpdf->loadHeaderView('pdf.common.header_landscape'); //farmacia::layouts.oficio.header
            $mpdf->loadView('farmacia::reports.notaIngreso.oficio', compact('ingreso'));
            if ($usuarioImprime) {
                $mpdf->getMpdf()->SetFooter("| $usuarioImprime |");
            }
            return $mpdf->stream();
        }
    }

    private function getData($request): \Illuminate\Database\Eloquent\Builder
    {
        $query = MovIngreso::query()
            ->whereHas('notaIngreso')
            ->whereHas('destino', function ($q) {
                $q->where('idTipoLocales', 'F');
            })
            ->with([
                // 'documentoView',
                'notaIngreso',
                'estado',
                'tipoConcepto',
                'tipoDocumento',
                'origen',
                'destino',
            ])
            ->orderBy('FechaCreacion', 'desc');

        isset($request->fechaInicio) && $query->whereDate('fechaCreacion', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('fechaCreacion', '<=', $request->fechaFin);
        isset($request->almacenId) && $query->where('idAlmacenDestino', $request->almacenId);
        isset($request->movNumero) && $query->where('MovNumero', $request->movNumero);
        isset($request->conceptoId) && $query->where('idTipoConcepto', $request->conceptoId);
        isset($request->documentoNumero) && $query->whereNroDocumento($request->documentoNumero);
        isset($request->idCuenta) && $query->whereHas('notaIngreso', function ($q) use ($request) {
            $q->where('idCuentaAtencion', $request->idCuenta);
        });
        isset($request->NroDocumento) && $query->whereHas('notaIngreso', function ($q) use ($request) {
            $q->whereHas('paciente', function ($q) use ($request) {
                $q->where('NroDocumento', $request->NroDocumento);
            });
        });
        isset($request->comprobante) && $query->whereHas('detalles', function ($q) use ($request) {
            $q->where('DocumentoNumero', 'like', "%{$request->comprobante}%");
        });

        return $query;
    }
}
