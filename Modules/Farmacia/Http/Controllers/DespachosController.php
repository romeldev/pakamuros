<?php

namespace Modules\Farmacia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Models\NotaSalida;
use Illuminate\Support\Facades\Validator;
use Modules\Farmacia\Http\Resources\NotaSalida\NotaSalidaShowResource;
use Modules\Farmacia\Models\NotaIngreso;

class DespachosController extends Controller
{

    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Year' => 'required',
            'NroDocumento' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $salida = NotaSalida::query()
            ->with([
                'Estado',
                'TipoConcepto',
                'TipoDocumento',
                'Origen',
                'Destino',
                "Detalles.Bien",
            ])
            ->where('DocumentoNumero', $request->NroDocumento)
            ->whereYear('fechaCreacion', $request->Year)
            ->first();

        if (!$salida) {
            throw new \Exception('No se encontró el despacho con el número de documento: ' . $request->NroDocumento . ' del año: ' . $request->Year);
        }

        if ($salida->IdEstadoRecepcion != 1) {
            throw new \Exception('El despacho tiene un estado de ' . $salida->EstadoRecepcion->Descripcion);
        }

        return response()->json(NotaSalidaShowResource::make($salida));
    }

    public function store(Request $request)
    {
        $salida = NotaSalida::where('MovNumero', $request->MovNumero)->first();
        DB::connection('sigh')->beginTransaction();
        try {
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

            if ($salida->IdEstadoRecepcion != 1) {
                return response()->json(['message' => 'El despacho ya ha sido recibido o no está en estado de recepción'], 400);
            }

            $data = NotaSalidaShowResource::make($salida)->resolve();
            $data['Detalles'] = $data['Detalles']->map(function ($detalle) {
                return $detalle->resolve();
            });
            //ADD NEW DATA
            $data['IdCuenta'] = null;
            $data['IdComprobantePago'] = null;
            $data['MotivoRechazo'] = null;
            $data['RUC'] = null;
            $data['IdProveedor'] = null;
            $data['IdTipoCompra'] = null;
            $data['IdTipoProceso'] = null;
            $data['NumeroProceso'] = null;
            $data['IdPaciente'] = null;
            $data['IdFuenteFinanciamiento'] = null;
            $data['IdEstadoRecepcion'] = 2;

            $data['DocumentoOrigenId'] = $data['DocumentoIdTipo'];
            $data['DocumentoOrigenNumero'] = $data['DocumentoNumero'];
            $data['MovOrigenNumero'] = $data['MovNumero'];
            $data['FechaDocOrigen'] = $salida->fechaCreacion->format('Y-m-d H:i');
            $data['FechaRecepcion'] = now()->format('Y-m-d H:i');
            NotaIngreso::store($data);
            //
            $salida->IdEstadoRecepcion = 2;
            $salida->save();
            DB::connection('sigh')->commit();
        } catch (\Throwable $th) {
            DB::connection('sigh')->rollBack();
            return handleThrowable($th);
        }

        return response()->json(['message' => 'Despacho creado exitosamente'], 201);
    }
}
