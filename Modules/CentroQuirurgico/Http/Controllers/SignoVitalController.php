<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use App\SIGH\Models\ConsultaExterna\ProgramacionMedica;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\CentroQuirurgico\Http\Resources\SignoVitalResource;
use Modules\CentroQuirurgico\Http\Requests\SignoVitalRequest;
use Modules\CentroQuirurgico\Models\SignoVital;

class SignoVitalController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $data = SignoVital::whereIn('IdAtencion', [$request->IdAtencion,$request->IdEmerHosp])
            ->with(['Responsable'])
            ->orderBy('Fecha', 'desc')
            ->get();

        return SignoVitalResource::collection($data);
    }

    public function store(SignoVitalRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $signoVital = (new SignoVital())->saveData($request);
            // return new SignoVitalResource($signoVital);
            DB::connection()->commit();
            return new SignoVitalResource($signoVital);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(SignoVital $signoVital)
    {
        return new SignoVitalResource($signoVital);
    }

    public function update(SignoVitalRequest $request, SignoVital $signoVital)
    {
        DB::connection()->beginTransaction();
        try {
            $signoVital->saveData($request);
            // return new SignoVitalResource($signoVital);
            DB::connection()->commit();
            return new SignoVitalResource($signoVital);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(SignoVital $signoVital)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $signoVital->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
