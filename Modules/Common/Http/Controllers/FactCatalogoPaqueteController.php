<?php

namespace Modules\Common\Http\Controllers;

// use App\SIGH\Models\Facturacion\FactCatalogoPaquete;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\FactCatalogoPaqueteRequest;
use Modules\Common\Http\Resources\FactCatalogoPaqueteResource;
use Modules\Common\Models\FactCatalogoPaquete;

class FactCatalogoPaqueteController extends Controller
{
    public function index(Request $request)
    {
        $data = FactCatalogoPaquete::query()
            ->select([
                'idFactPaquete',
                'idPuntoCarga',
                'idProducto',
                'Cantidad',
                'Precio',
                'Importe',

            ])
            ->when($request->idProducto, function($q, $value){
                $q->where("idProducto", "like", "%{$value}%");
            })
            ->orderBy('idFactPaquete', 'desc')
            ->paginate($request->itemsPerPage ?? 10);

        return FactCatalogoPaqueteResource::collection($data);
    }

    // falta corregir el store
    public function store(FactCatalogoPaqueteRequest $request)
    {
        // Inicia una transacción en la conexión 'sigh'
        DB::connection('sigh')->beginTransaction();
        try {
            // Crea una instancia de FactCatalogoPaquete y guarda los datos utilizando el método saveData
            $FactCatalogoPaquete = new FactCatalogoPaquete();
            $FactCatalogoPaquete->saveData(
                $request->Codigo,
                $request->Descripcion,
                $request->idTipoFinanciamiento,
                $request->FechaCreacion,
                $request->idUsuario,
                $request->idEstado,
                $request->TipoPaquete,
                $request->IdPuntoCarga
            );

            // Si todo sale bien, confirma la transacción
            DB::connection('sigh')->commit();

            // Devuelve el recurso de FactCatalogoPaquete como respuesta
            return new FactCatalogoPaqueteResource($FactCatalogoPaquete);
        } catch (\Exception $e) {
            // Si hay un error, revierte la transacción
            DB::connection('sigh')->rollBack();

            // Devuelve un mensaje de error
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }



    public function update(FactCatalogoPaqueteRequest $request, FactCatalogoPaquete $FactCatalogoPaquete)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // $FactCatalogoPaquete->saveData($request);
            // return new FactCatalogoPaqueteResource($FactCatalogoPaquete);
            DB::connection('sigh')->commit();
            return new FactCatalogoPaqueteResource($FactCatalogoPaquete);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(FactCatalogoPaquete $FactCatalogoPaquete)
    {
        return new FactCatalogoPaqueteResource($FactCatalogoPaquete);
    }

    public function destroy(FactCatalogoPaquete $FactCatalogoPaquete)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $FactCatalogoPaquete->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
