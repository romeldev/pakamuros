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
            // ->select([
            //     'idFactPaquete',
            //     'Codigo',
            //     'Descripcion',
            //     'FechaCreacion',
            //     'idUsuario',
            //     'IdPuntoCarga',

            // ])
            ->when($request->Descripcion, function($q, $value){
                $q->where("Descripcion", "like", "%{$value}%");
            })
            ->when($request->Codigo, function($q, $value){
                $q->where("Codigo", "like", "%{$value}%");
            })
            ->orderBy('idFactPaquete', 'desc')
            ->paginate($request->itemsPerPage ?? 10);

        return FactCatalogoPaqueteResource::collection($data);
    }
    public function store(FactCatalogoPaqueteRequest $request)
    {
            // Validar si el Código ya existe
        $codigoExiste = FactCatalogoPaquete::where('Codigo', $request->Codigo)->exists();
        if ($codigoExiste) {
            return response()->json(['error' => 'El Código del paquete ya existe.'], 400);
        }
        $descripcionExiste = FactCatalogoPaquete::where('Descripcion', $request->Descripcion)->exists();
        if ($descripcionExiste) {
            return response()->json(['error' => 'El Nombre del Paquete ya existe.'], 400);
        }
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

    public function update(FactCatalogoPaqueteRequest $request, $id)
    {
        // Verifica si $id es un entero
        if (!is_numeric($id) || intval($id) <= 0) {
            return response()->json(['error' => 'ID inválido'], 400);
        }

        // Verificar si el Código ya existe, ignorando el registro actual
        $codigoExiste = FactCatalogoPaquete::where('Codigo', $request->Codigo)
            ->where('idFactPaquete', '<>', $id) // Ignora el registro actual
            ->exists();

        if ($codigoExiste) {
            return response()->json(['error' => 'El código del paquete ya existe.'], 400);
        }

        // Verificar si la Descripción ya existe, ignorando el registro actual
        $descripcionExiste = FactCatalogoPaquete::where('Descripcion', $request->Descripcion)
            ->where('idFactPaquete', '<>', $id) // Ignora el registro actual
            ->exists();

        if ($descripcionExiste) {
            return response()->json(['error' => 'El Nombre del Paquete ya existe.'], 400);
        }
        // Inicia una transacción en la conexión 'sigh'
        DB::connection('sigh')->beginTransaction();
        try {
            // Encuentra el registro en FactCatalogoPaquete por su ID
            $paquete = FactCatalogoPaquete::findOrFail($id);

            // Actualiza el registro en FactCatalogoPaquete
            $paquete->Codigo = $request->Codigo;
            $paquete->Descripcion = $request->Descripcion;
            $paquete->idTipoFinanciamiento = $request->idTipoFinanciamiento;
            // $paquete->FechaCreacion = now()->format('Y-m-d H:i:s');
            // $paquete->idUsuario = auth()->id();
            $paquete->idEstado = $request->idEstado;
            $paquete->TipoPaquete = $request->TipoPaquete;
            $paquete->IdPuntoCarga = $request->IdPuntoCarga;
            $paquete->save();

            // Elimina los detalles existentes relacionados con este paquete
            FacturacionCatalogoPaquetes::where('idFactPaquete', $id)->delete();

            // Guarda los nuevos detalles en FacturacionCatalogoPaquetes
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

            // Devuelve el recurso actualizado de FactCatalogoPaquete como respuesta
            return new FactCatalogoPaqueteResource($paquete);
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
