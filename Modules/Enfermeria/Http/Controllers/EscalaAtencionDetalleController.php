<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Requests\EscalaAtencionDetalleRequest;
use Modules\Enfermeria\Http\Resources\EscalaAtencionDetalleResource;
use Modules\Enfermeria\Models\EscalaAtencionDetalle;
use Modules\Enfermeria\Models\EscalaAtencionDetalleDetalle;

class EscalaAtencionDetalleController extends Controller
{
    public function index(Request $request)
    {
        $data = EscalaAtencionDetalle::query()
            // ->when($request->Descripcion, function($q, $value){
            //     $q->where("Descripcion", "like", "%{$value}%");
            // })
            // ->when($request->Codigo, function($q, $value){
            //     $q->where("Codigo", "like", "%{$value}%");
            // })
            ->when($request->IdAtencion, function ($query) use ($request) {
                return $query->where('IdAtencion', $request->IdAtencion);
            })
            ->paginate($request->itemsPerPage ?? 10);

        return EscalaAtencionDetalleResource::collection($data);
    }
    public function store(EscalaAtencionDetalleRequest $request)
    {
        DB::beginTransaction();
        try {
            // Crear nueva cabecera y asignar manualmente FechaRegistro e IdUsuario
            $escaladetalle = new EscalaAtencionDetalle();
            $escaladetalle->IdAtencion = $request->IdAtencion;
            $escaladetalle->IdEscala = $request->IdEscala;
            $escaladetalle->FechaRegistro = now()->format('Y-m-d H:i');
            $escaladetalle->IdUsuario = auth()->id();

            // Llamar al método saveData sin asignar los campos FechaRegistro e IdUsuario
            $escaladetalle->saveData($request);

            DB::commit();
            return new EscalaAtencionDetalleResource($escaladetalle);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function update(EscalaAtencionDetalleRequest $request, EscalaAtencionDetalle $escaladetalle)
    {
        DB::beginTransaction();
        try {
            $escaladetalle->saveData($request);
            DB::commit();
            return new EscalaAtencionDetalleResource($escaladetalle);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(EscalaAtencionDetalle $escaladetalle)
    {
        return new EscalaAtencionDetalleResource($escaladetalle);
    }

    public function destroy($escaladetalle)
    {
        DB::beginTransaction();
        try {
            // Encuentra el registro de EscalaAtencionDetalle
            $caida = EscalaAtencionDetalle::findOrFail($escaladetalle);

            // Elimina los detalles asociados en EscalaAtencionDetalleDetalle
            EscalaAtencionDetalleDetalle::where('IdEscalaAtencionDetalle', $caida->IdEscalaAtencionDetalle)->delete();

            // Elimina el registro de EscalaAtencionDetalle
            $caida->delete();

            // Confirma la transacción si todo sale bien
            DB::commit();

            return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
    public function caidasAdultos(EscalaAtencionDetalle $escaladetalle, Request $request)
    {
        $view = view('enfermeria::reports.riesgocaidas.caidasAdultos', compact('escala'))->render();
        if($request->format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $escaladetalle->atencion->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function caidasPediatricos(EscalaAtencionDetalle $escaladetalle, Request $request)
    {
        $view = view('enfermeria::reports.riesgocaidas.caidasPediatricos', compact('escala'))->render();
        if($request->format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '15mm');
        $pdf->setOption('margin-right', '15mm');
        $pdf->setOption('margin-bottom', '30mm');
        $pdf->setOption('footer-left', $escaladetalle->atencion->MedicoEgreso->Empleado->ApellidosNombres);
        $pdf->setOption('header-html', view('emergencia::reports.common.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline();
    }
}
