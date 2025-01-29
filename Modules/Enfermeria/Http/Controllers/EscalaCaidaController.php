<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Requests\EscalaCaidaRequest;
use Modules\Enfermeria\Http\Requests\EscalaCrudRequest;
use Modules\Enfermeria\Http\Resources\EscalaCaidaResource;
use Modules\Enfermeria\Http\Resources\EscalaCrudResource;
use Modules\Enfermeria\Models\EscalaCaidaCabecera;
use Modules\Enfermeria\Models\EscalaCaidaDetalle;
use Modules\Enfermeria\Models\EscalaCrud;

class EscalaCaidaController extends Controller
{
    public function index(Request $request)
    {
        $data = EscalaCaidaCabecera::query()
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

        return EscalaCaidaResource::collection($data);
    }
    public function store(EscalaCaidaRequest $request)
    {
        DB::beginTransaction();
        try {
            // Crear nueva cabecera y asignar manualmente FechaRegistro e IdUsuario
            $caida = new EscalaCaidaCabecera();
            $caida->IdAtencion = $request->IdAtencion;
            $caida->IdEscala = $request->IdEscala;
            $caida->FechaRegistro = now()->format('Y-m-d H:i');
            $caida->IdUsuario = auth()->id();

            // Llamar al método saveData sin asignar los campos FechaRegistro e IdUsuario
            $caida->saveData($request);

            DB::commit();
            return new EscalaCaidaResource($caida);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function update(EscalaCaidaRequest $request, EscalaCaidaCabecera $escala)
    {
        DB::beginTransaction();
        try {
            $escala->saveData($request);
            DB::commit();
            return new EscalaCaidaResource($escala);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(EscalaCaidaCabecera $escala)
    {
        return new EscalaCaidaResource($escala);
    }

    public function destroy($escala)
    {
        DB::beginTransaction();
        try {
            // Encuentra el registro de EscalaCaidaCabecera
            $caida = EscalaCaidaCabecera::findOrFail($escala);

            // Elimina los detalles asociados en EscalaCaidaDetalle
            EscalaCaidaDetalle::where('IdEscalaCaida', $caida->IdEscalaCaida)->delete();

            // Elimina el registro de EscalaCaidaCabecera
            $caida->delete();

            // Confirma la transacción si todo sale bien
            DB::commit();

            return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
    public function caidasAdultos(EscalaCaidaCabecera $escala, Request $request)
    {
        $view = view('enfermeria::reports.riesgocaidas.caidasAdultos', compact('escala'))->render();
        if($request->format=='html') return $view;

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

    public function caidasPediatricos(EscalaCaidaCabecera $escala, Request $request)
    {
        $view = view('enfermeria::reports.riesgocaidas.caidasPediatricos', compact('escala'))->render();
        if($request->format=='html') return $view;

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
