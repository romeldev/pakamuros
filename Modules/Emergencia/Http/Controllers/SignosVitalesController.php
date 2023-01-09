<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Ticket;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\Emergencia\Http\Requests\SignosVitalesRequest;
use Modules\Emergencia\Http\Resources\SignosVitalesResource;
use Modules\Emergencia\Models\SignosVitales;

class SignosVitalesController extends Controller
{
    public function index(Request $request)
    {
        $signosVitales = SignosVitales::firstWhere('IdIngreso', $request->IdIngreso);

        return new SignosVitalesResource($signosVitales);
    }

    public function store(SignosVitalesRequest $request)
    {
        DB::beginTransaction();
        try {
            $signosVitales = new SignosVitales();
            $signosVitales->saveData($request);
            // return new SignosVitalesResource($signosVitales);
            DB::commit();
            return new SignosVitalesResource($signosVitales);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(SignosVitalesRequest $request, SignosVitales $signosVitales)
    {
        DB::beginTransaction();
        try {
            $signosVitales->saveData($request);
            // return new SignosVitalesResource($signosVitales);
            DB::commit();
            return new SignosVitalesResource($signosVitales);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(SignosVitales $signosVitales)
    {
        return new SignosVitalesResource($signosVitales);
    }

    public function destroy(SignosVitales $signosVitales)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $signosVitales->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
