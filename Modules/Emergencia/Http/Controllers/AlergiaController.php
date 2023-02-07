<?php

namespace Modules\Emergencia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\AlergiaRequest;
use Modules\Emergencia\Http\Resources\AlergiaResource;
use Illuminate\Support\Facades\Validator;
use App\SIGH\Models\Common\Alergia;
use App\SIGH\Models\Common\Paciente;

class AlergiaController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdPaciente' => 'nullable|numeric',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = Alergia::where('IdPaciente', $request->IdPaciente)->get();

        return AlergiaResource::collection($data);
    }

    public function store(AlergiaRequest $request)
    {
        DB::beginTransaction();
        try {
            $alergia = new Alergia();
            $alergia->saveData($request);
            // return new AlergiaResource($alergia);
            DB::commit();
            return new AlergiaResource($alergia);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Alergia $alergia)
    {
        return new AlergiaResource($alergia);
    }

    public function update(AlergiaRequest $request, Alergia $alergia)
    {
        DB::beginTransaction();
        try {
            $alergia->saveData($request);
            // return new AlergiaResource($alergia);s
            DB::commit();
            return new AlergiaResource($alergia);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(Request $request, Alergia $alergia)
    {
        DB::beginTransaction();
        try {
            $alergia->deleteData();
            return response()->json([ 'deleted' => true ]);
            DB::commit();
            return response()->json([ 'deleted' => true ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateTieneAlergias(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdPaciente' => 'nullable|numeric',
            'TieneAlergias' => 'nullable|boolean',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        // dd($request->TieneAlergias);

        $paciente = Paciente::find($request->IdPaciente);
        $paciente->update(['TieneAlergias' => $request->TieneAlergias]);

        return response()->json([ 'data' => $paciente->only(['IdPaciente', 'TieneAlergias']) ]);
    }
}
