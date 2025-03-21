<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Requests\EscalaAtencionDetalleRequest;
use Modules\Enfermeria\Http\Requests\EscalaAtencionRequest;
use Modules\Enfermeria\Http\Resources\EscalaAtencionDetalleResource;
use Modules\Enfermeria\Http\Resources\EscalaAtencionResource;
use Modules\Enfermeria\Http\Resources\EscalaCampoDetalleResource;
use Modules\Enfermeria\Models\EscalaAtencion;
use Modules\Enfermeria\Models\EscalaAtencionDetalle;
use Modules\Enfermeria\Models\EscalaAtencionDetalleDetalle;
use Modules\Enfermeria\Models\EscalaCampoDetalle;

class EscalaAtencionController extends Controller
{
    public function index(Request $request)
    {
        $data = EscalaAtencion::query()
            // ->when($request->Descripcion, function($q, $value){
            //     $q->where("Descripcion", "like", "%{$value}%");
            // })
            // ->when($request->Codigo, function($q, $value){
            //     $q->where("Codigo", "like", "%{$value}%");
            // })
            ->when($request->IdAtencion, function ($query) use ($request) {
                return $query->where('IdAtencion', $request->IdAtencion);
            })
            ->get();

        return EscalaAtencionResource::collection($data);
    }

    public function store(EscalaAtencionRequest $request)
    {
        DB::beginTransaction();
        try {
            // Crear la atención de escala
            $escalaAtencion = new EscalaAtencion();
            $escalaAtencion->IdAtencion = $request->IdAtencion;
            $escalaAtencion->IdEscala = $request->IdEscala;
            $escalaAtencion->FechaRegistro = now()->format('Y-m-d H:i');
            $escalaAtencion->IdUsuario = auth()->id(); // Usuario autenticado
            $escalaAtencion->save();

            // Guardar los detalles de la atención
            foreach ($request->Subescalas as $idSubescala => $subescala) {
                $detalleCreado = new EscalaAtencionDetalle();
                $detalleCreado->IdEscalaAtencion = $escalaAtencion->IdEscalaAtencion;
                $detalleCreado->IdSubescala = $idSubescala; // Usar el IdSubescala como clave
                $detalleCreado->Comentario = $subescala['Comentario'];
                $detalleCreado->Puntaje = $subescala['Puntaje'];
                $detalleCreado->save();

                // Guardar los campos y valores seleccionados
                foreach ($subescala['Campos'] as $idCampo => $idValorCampo) {
                    $campoCreado = new EscalaCampoDetalle();
                    $campoCreado->IdEscalaAtencionDetalle = $detalleCreado->IdEscalaAtencionDetalle;
                    $campoCreado->IdCampo = $idCampo;
                    $campoCreado->IdValorCampo = $idValorCampo;
                    $campoCreado->save();
                }
            }

            DB::commit();

            // Devolver la respuesta con los datos creados
            return response()->json([
                'message' => 'Escala registrada correctamente.',
                'data' => $escalaAtencion->load('escalaDetalles.camposDetalle.valorCampo'), // Corregido aquí
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al registrar la escala.',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(EscalaAtencionRequest $request, $escaladetalle)
    {
        DB::beginTransaction();
        try {
            // Buscar la atención de escala existente
            $escalaAtencion = EscalaAtencion::findOrFail($escaladetalle);
            if (!$escalaAtencion) {
                return response()->json(['error' => 'Escala de atención no encontrada.'], 404);
            }

            // Actualizar los campos permitidos
            $escalaAtencion->IdAtencion = $request->IdAtencion;
            $escalaAtencion->IdEscala = $request->IdEscala;
            $escalaAtencion->save();

            // Eliminar los detalles existentes y sus valores relacionados para evitar duplicados
            foreach ($escalaAtencion->escalaDetalles as $detalle) {
                $detalle->camposDetalle()->delete(); // Eliminar los campos de cada detalle
                $detalle->delete(); // Luego eliminar el detalle en sí
            }

            // Guardar los nuevos detalles de la atención
            foreach ($request->Subescalas as $idSubescala => $subescala) {
                $detalleCreado = new EscalaAtencionDetalle();
                $detalleCreado->IdEscalaAtencion = $escalaAtencion->IdEscalaAtencion;
                $detalleCreado->IdSubescala = $idSubescala;
                $detalleCreado->Comentario = $subescala['Comentario'];
                $detalleCreado->Puntaje = $subescala['Puntaje'];
                $detalleCreado->save();

                // Guardar los campos y valores seleccionados
                foreach ($subescala['Campos'] as $idCampo => $idValorCampo) {
                    $campoCreado = new EscalaCampoDetalle();
                    $campoCreado->IdEscalaAtencionDetalle = $detalleCreado->IdEscalaAtencionDetalle;
                    $campoCreado->IdCampo = $idCampo;
                    $campoCreado->IdValorCampo = $idValorCampo;
                    $campoCreado->save();
                }
            }

            DB::commit();

            // Devolver la respuesta con los datos actualizados
            return response()->json([
                'message' => 'Escala actualizada correctamente.',
                'data' => $escalaAtencion->load('escalaDetalles.camposDetalle.valorCampo'),
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al actualizar la escala.',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function show(EscalaAtencion $escaladetalle)
    {
        return new EscalaAtencionResource($escaladetalle);
    }

    public function destroy(EscalaAtencion $escaladetalle)
    {
        DB::beginTransaction();
        try {
            // Eliminar los campos asociados a cada detalle (EnfEscalaCampoDetalle)
            foreach ($escaladetalle->escalaDetalles as $detalle) {
                foreach ($detalle->camposDetalle as $campoDetalle) {
                    // Eliminar el campo detalle (EnfEscalaCampoDetalle)
                    $campoDetalle->delete();
                }
            }

            // Eliminar los detalles de la escala de atención (EnfEscalaAtencionDetalle)
            foreach ($escaladetalle->escalaDetalles as $detalle) {
                $detalle->delete();
            }

            // Eliminar la escala de atención principal (EnfEscalaAtencion)
            $escaladetalle->delete();

            DB::commit();

            // Devolver la respuesta con mensaje de éxito
            return response()->json([
                'message' => 'Escala de atención y sus detalles eliminados correctamente.',
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al eliminar la escala de atención y sus detalles.',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    //HISTORIAL
    public function historialEscala($IdAtencion)
    {
        // Obtener los datos de la base de datos
        $escalas = EscalaAtencion::with(['escalaDetalles.camposDetalle'])
            ->where('IdAtencion', $IdAtencion)
            ->get();

        // Preparar los datos sin agrupar por nombreEscala
        $result = [];
        foreach ($escalas as $escala) {
            $fechaRegistro = $escala->FechaRegistro ? $escala->FechaRegistro->format('Y-m-d H:i') : 'Sin fecha';

            $escalaData = [
                'IdEscalaAtencion' => $escala->IdEscalaAtencion, // Identificador único
                'nombreEscala' => $escala->escala->Descripcion ?? 'Sin nombre',
                'FechaRegistro' => $fechaRegistro,
                'subescalas' => [],
            ];

            // Recorrer las subescalas de la escala actual
            foreach ($escala->escalaDetalles as $subescala) {
                $subescalaData = [
                    'IdSubescala' => $subescala->IdSubescala,
                    'nombreSubescala' => $subescala->subescala->Descripcion ?? 'Sin nombre',
                    'Puntaje' => $subescala->Puntaje ?? 0, // Incluimos el puntaje
                    'Comentario' => $subescala->Comentario ?? null,
                    'camposDetalle' => EscalaCampoDetalleResource::collection($subescala->camposDetalle)->toArray($subescala->camposDetalle),
                ];

                $escalaData['subescalas'][] = $subescalaData;
            }

            $result[] = $escalaData;
        }

        // Retornar la respuesta en formato JSON
        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }


    public function generarPdf(EscalaAtencion $escaladetalle, Request $request)
    {
        // Obtener los datos de la escala con sus relaciones
        $escala = $escaladetalle->load([
            'escalaDetalles.camposDetalle.valorCampo', 
            'escalaDetalles.subescala',
            'escalaDetalles.subescala.rangos' // Cargar los rangos asociados a la subescala
        ]);
    
        // Renderizar la vista dinámica
        $view = view('enfermeria::reports.escalas.dinamico', compact('escala'))->render();
    
        // Si el formato es HTML, devolver la vista
        if ($request->format == 'html') return $view;
    
        // Generar el PDF
        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $escala->atencion->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
    
        return $pdf->inline();
    }
}