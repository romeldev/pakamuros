<?php

namespace Modules\Emergencia\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\Emergencia\Http\Requests\SignosVitalesRequest;
use Modules\Emergencia\Http\Resources\SignosVitalesResource;
use Modules\Emergencia\Models\Triaje;


class SignosVitalesController extends Controller
{
    public function update(SignosVitalesRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $item = Triaje::find($id);
            $item->saveSignosVitales($request);
            // return new SignosVitalesResource($item);
            DB::commit();
            return new SignosVitalesResource($item);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show($id)
    {
        $item = Triaje::find($id);
        return new SignosVitalesResource($item);
    }
}
