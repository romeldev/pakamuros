<?php

namespace Modules\Common\Http\Controllers;

// use App\SIGH\Models\Facturacion\FactCatalogoPaquete;

use App\Models\Mantenimiento\FactCatalogoServiciosPtos;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoBienInsumoHosp;
use App\SIGH\Models\Facturacion\PuntoCarga;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\FactCatalogoPaqueteRequest;
use Modules\Common\Http\Resources\FactCatalogoPaqueteResource;
use Modules\Common\Http\Resources\FactListPaqueteResource;
use Modules\Common\Models\FactCatalogoPaquete;
use Modules\Common\Models\FactPuntoCarga;
use Modules\Common\Models\FacturacionCatalogoPaquetes;

class FactCatalogoPaqueteController extends Controller
{
    public function index(Request $request)
    {
        $data = FactCatalogoPaquete::query()
            ->when($request->Descripcion, function($q, $value){
                $q->where("Descripcion", "like", "%{$value}%");
            })
            ->when($request->Codigo, function($q, $value){
                $q->where("Codigo", "like", "%{$value}%");
            })
            ->when($request->Estado === '1', function ($q) {
                $q->where('Estado', true); // Filtrar registros activos
            })
            ->when($request->Estado === '0', function ($q) {
                $q->where('Estado', false); // Filtrar registros inactivos
            })     
            ->orderBy('idFactPaquete', 'desc')
            ->paginate($request->itemsPerPage ?? 10);

        return FactCatalogoPaqueteResource::collection($data);
    }
    public function store(FactCatalogoPaqueteRequest $request)
    {
            // Validar si el Código ya existe
        // $codigoExiste = FactCatalogoPaquete::where('Codigo', $request->Codigo)->exists();
        // if ($codigoExiste) {
        //     return response()->json(['error' => 'El Código del paquete ya existe.'], 400);
        // }
        // $descripcionExiste = FactCatalogoPaquete::where('Descripcion', $request->Descripcion)->exists();
        // if ($descripcionExiste) {
        //     return response()->json(['error' => 'El Nombre del Paquete ya existe.'], 400);
        // }
        // Inicia una transacción en la conexión 'sigh'
        DB::connection('sigh')->beginTransaction();
        try {
            // Crear el registro en FactCatalogoPaquete
            $paquete = new FactCatalogoPaquete();
            $paquete->Codigo = $request->Codigo;
            $paquete->Descripcion = $request->Descripcion;
            $paquete->idTipoFinanciamiento = $request->idTipoFinanciamiento;
            $paquete->FechaCreacion = now()->format('Y-m-d H:i');
            $paquete->idUsuario = auth()->id();
            $paquete->idEstado = $request->idEstado;
            $paquete->TipoPaquete = $request->TipoPaquete;
            $paquete->IdPuntoCarga = $request->IdPuntoCarga;
            $paquete->save();

            // Guardar los detalles en FacturacionCatalogoPaquetes
            foreach ($request->Detalles as $detalle) {
                $facturacionDetalle = new FacturacionCatalogoPaquetes();
                $facturacionDetalle->idPuntoCarga = $detalle['idPuntoCarga'];
                $facturacionDetalle->idProducto = $detalle['idProducto'];
                $facturacionDetalle->Cantidad = $detalle['Cantidad'];
                $facturacionDetalle->Precio = $detalle['Precio'];
                $facturacionDetalle->Importe = $detalle['Importe'];
                $facturacionDetalle->idFactPaquete = $paquete->idFactPaquete;
                $facturacionDetalle->save();
            }

            // Si todo sale bien, confirma la transacción
            DB::connection('sigh')->commit();

            // Devuelve el recurso de FactCatalogoPaquete como respuesta
            return new FactCatalogoPaqueteResource($paquete);
        } catch (\Exception $e) {
            // Si hay un error, revierte la transacción
            DB::connection('sigh')->rollBack();

            // Devuelve un mensaje de error
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function update(FactCatalogoPaqueteRequest $request, FactCatalogoPaquete $factCatalogoPaquete)
    {
        // Inicia una transacción en la conexión 'sigh'
        DB::connection('sigh')->beginTransaction();

        try {
            // Actualizar el registro en FactCatalogoPaquete
            $factCatalogoPaquete->Codigo = $request->Codigo;
            $factCatalogoPaquete->Descripcion = $request->Descripcion;
            $factCatalogoPaquete->idTipoFinanciamiento = $request->idTipoFinanciamiento;
            // $factCatalogoPaquete->FechaCreacion = now()->format('Y-m-d H:i');
            // $factCatalogoPaquete->idUsuario = auth()->id();
            $factCatalogoPaquete->idEstado = $request->idEstado;
            $factCatalogoPaquete->TipoPaquete = $request->TipoPaquete;
            $factCatalogoPaquete->IdPuntoCarga = $request->IdPuntoCarga;
            $factCatalogoPaquete->save();

            // Eliminar los detalles existentes (si prefieres este enfoque)
            FacturacionCatalogoPaquetes::where('idFactPaquete', $factCatalogoPaquete->idFactPaquete)->delete();

            // Guardar los nuevos detalles
            foreach ($request->Detalles as $detalle) {
                $facturacionDetalle = new FacturacionCatalogoPaquetes();
                $facturacionDetalle->idPuntoCarga = $detalle['idPuntoCarga'];
                $facturacionDetalle->idProducto = $detalle['idProducto'];
                $facturacionDetalle->Cantidad = $detalle['Cantidad'];
                $facturacionDetalle->Precio = $detalle['Precio'];
                $facturacionDetalle->Importe = $detalle['Importe'];
                $facturacionDetalle->idFactPaquete = $factCatalogoPaquete->idFactPaquete;
                $facturacionDetalle->save();
            }

            // Si todo sale bien, confirma la transacción
            DB::connection('sigh')->commit();

            // Devuelve el recurso actualizado de FactCatalogoPaquete como respuesta
            return new FactCatalogoPaqueteResource($factCatalogoPaquete);

        } catch (\Exception $e) {
            // Si hay un error, revierte la transacción
            DB::connection('sigh')->rollBack();

            // Devuelve un mensaje de error
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show(FactCatalogoPaquete $FactCatalogoPaquete)
    {
        return new FactCatalogoPaqueteResource($FactCatalogoPaquete);
    }

    public function destroy($id)
    {
        // Inicia una transacción en la conexión 'sigh'
        DB::connection('sigh')->beginTransaction();

        try {
            // Encuentra el registro de FactCatalogoPaquete
            $paquete = FactCatalogoPaquete::findOrFail($id);

            // Elimina los detalles asociados en FacturacionCatalogoPaquetes
            FacturacionCatalogoPaquetes::where('idFactPaquete', $paquete->idFactPaquete)->delete();

            // Elimina el registro de FactCatalogoPaquete
            $paquete->delete();

            // Confirma la transacción si todo sale bien
            DB::connection('sigh')->commit();

            return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
        } catch (\Exception $e) {
            // Revierte la transacción en caso de error
            DB::connection('sigh')->rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

}
