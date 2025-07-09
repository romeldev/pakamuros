<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Laboratorio\Models\v1\Orden;
use Modules\CentroQuirurgico\Models\Checklist;
use Modules\CentroQuirurgico\Models\ItemChecklist;
use Modules\CentroQuirurgico\Http\Resources\ChecklistResource;
use Modules\CentroQuirurgico\Http\Resources\LaboratorioResource;
use Modules\CentroQuirurgico\Http\Resources\ItemChecklistResource;

class ChecklistController extends Controller
{
    public function index(Request $request)
    {
        $data = Orden::with([
            'examenes.pruebas', // Cargar Solicitud y TipoSolicitud
        ])
            ->paginate($request->itemsPerPage ?? 10);
        return LaboratorioResource::collection($data);
    }


    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            $record = (new Checklist())->saveData($request->all());
            DB::commit();
            return response()->json(['message' => 'Registro creado con éxito'], 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public function show($tipo)
    {

        $checklist = Checklist::where('Tipo', $tipo)->firstOrFail();

        return response()->json(ChecklistResource::make($checklist));
    }

    public function update(Request $request, ItemChecklist $seguimiento)
    {
        try {
            DB::beginTransaction();
            $record = $seguimiento->saveData($request->all());
            DB::commit();
            return response()->json(['message' => 'Registro actualizado con éxito'], 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public function destroy(ItemChecklist $seguimiento)
    {
        try {
            DB::beginTransaction();
            DB::commit();
            return response()->json(['message' => 'Registro eliminado con éxito'], 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }
}
