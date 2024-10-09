<?php

namespace Modules\Common\Http\Controllers;

// use App\SIGH\Models\Facturacion\FactCatalogoPaquete;

use App\Models\Mantenimiento\FactCatalogoServiciosPtos;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoBienInsumoHosp;
use App\SIGH\Models\Facturacion\PuntoCarga;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\FactCatalogoPaqueteRequest;
use Modules\Common\Http\Resources\FactCatalogoPaqueteResource;
use Modules\Common\Http\Resources\FactListPaqueteResource;
use Modules\Common\Models\FactCatalogoPaquete;
use Modules\Common\Models\FactPuntoCarga;
use Modules\Common\Models\FacturacionCatalogoPaquetes;

class NuevoNuevoController extends Controller
{
    public function index() // Para manejar las solicitudes GET a /nuevonuevo
    {
        $estadisticasAtenciones = DB::table('SIGH.dbo.Atenciones')
            ->selectRaw('
                COUNT(*) AS total_atenciones,
                SUM(CASE WHEN idEstadoAtencion = 0 THEN 1 ELSE 0 END) AS total_anulado,
                SUM(CASE WHEN idEstadoAtencion = 1 THEN 1 ELSE 0 END) AS total_registrado,
                SUM(CASE WHEN idEstadoAtencion = 2 THEN 1 ELSE 0 END) AS total_cerrado,
                SUM(CASE WHEN idEstadoAtencion = 3 THEN 1 ELSE 0 END) AS total_ausente
            ')
            ->first();

        $estadisticasPacientes = DB::table('SIGH.dbo.Pacientes')
            ->selectRaw('
                COUNT(*) AS total_pacientes,
                SUM(CASE WHEN IdTipoSexo = 1 THEN 1 ELSE 0 END) AS total_H,
                SUM(CASE WHEN IdTipoSexo = 2 THEN 1 ELSE 0 END) AS total_M
            ')
            ->first();

            $estadisticasCamas = DB::table('SIGH.dbo.Camas')
            ->selectRaw('
                COUNT(*) AS total_camas,
                SUM(CASE WHEN IdEstadoCama = 1 THEN 1 ELSE 0 END) AS total_disponible,
                SUM(CASE WHEN IdEstadoCama = 2 THEN 1 ELSE 0 END) AS total_reservada,
                SUM(CASE WHEN IdEstadoCama = 3 THEN 1 ELSE 0 END) AS total_ocupada
            ')
            ->first();

        // Combina ambos resultados en un solo objeto
        $resultados = [
            'atenciones' => $estadisticasAtenciones,
            'pacientes' => $estadisticasPacientes,
            'camas' => $estadisticasCamas,
        ];

        return response()->json($resultados);

    }

    public function obtenerPacientesPorEdad()
    {
        $pacientesGenero = DB::table('Pacientes')
            ->select(
                'IdTipoSexo',
                DB::raw('COUNT(*) as TotalPacientes'),
                DB::raw("
                    CASE
                        WHEN DATEDIFF(YEAR, FechaNacimiento, GETDATE()) < 3 THEN 'Bebe'
                        WHEN DATEDIFF(YEAR, FechaNacimiento, GETDATE()) < 13 THEN 'Niño'
                        WHEN DATEDIFF(YEAR, FechaNacimiento, GETDATE()) < 18 THEN 'Adolescente'
                        WHEN DATEDIFF(YEAR, FechaNacimiento, GETDATE()) < 26 THEN 'Joven'
                        WHEN DATEDIFF(YEAR, FechaNacimiento, GETDATE()) < 50 THEN 'Adulto'
                        ELSE 'Adulto Mayor'
                    END as CategoriaEdad
                ")
            )
            ->groupBy('IdTipoSexo', DB::raw("
                CASE
                    WHEN DATEDIFF(YEAR, FechaNacimiento, GETDATE()) < 3 THEN 'Bebe'
                    WHEN DATEDIFF(YEAR, FechaNacimiento, GETDATE()) < 13 THEN 'Niño'
                    WHEN DATEDIFF(YEAR, FechaNacimiento, GETDATE()) < 18 THEN 'Adolescente'
                    WHEN DATEDIFF(YEAR, FechaNacimiento, GETDATE()) < 26 THEN 'Joven'
                    WHEN DATEDIFF(YEAR, FechaNacimiento, GETDATE()) < 50 THEN 'Adulto'
                    ELSE 'Adulto Mayor'
                END
            "))
            ->get();

        return response()->json($pacientesGenero);
    }

    public function store(FactCatalogoPaqueteRequest $request)
    {
        // // dd($request->all());
        // $this->form = $request->all();
        // $form['FechaCreacion'] = now();
        // Inicia una transacción en la conexión 'sigh'
        DB::connection('sigh')->beginTransaction();
        try {
            // Crear el registro en FactCatalogoPaquete
            $paquete = new FactCatalogoPaquete();
            $paquete->Codigo = $request->Codigo;
            $paquete->Descripcion = $request->Descripcion;
            $paquete->idTipoFinanciamiento = $request->idTipoFinanciamiento;
            $paquete->FechaCreacion = now()->format('Y-m-d H:i:s');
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

        // Inicia una transacción en la conexión 'sigh'
        DB::connection('sigh')->beginTransaction();
        try {
            // Encuentra el registro en FactCatalogoPaquete por su ID
            $paquete = FactCatalogoPaquete::findOrFail($id);

            // Actualiza el registro en FactCatalogoPaquete
            $paquete->Codigo = $request->Codigo;
            $paquete->Descripcion = $request->Descripcion;
            $paquete->idTipoFinanciamiento = $request->idTipoFinanciamiento;
            $paquete->FechaCreacion = now()->format('Y-m-d H:i:s');
            $paquete->idUsuario = auth()->id();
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
