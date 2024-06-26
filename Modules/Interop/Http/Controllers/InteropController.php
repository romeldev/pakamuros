<?php

namespace Modules\Interop\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Interop\Http\Requests\InteropRequest;
use Modules\Interop\Http\Resources\InteropResource;
use Modules\Interop\Models\Interop;
use Illuminate\Support\Facades\DB;
use Modules\Interop\Http\Requests\InteropConfigPkcRequest;

class InteropController extends Controller
{
    public function saveConfigPkc(InteropConfigPkcRequest $request)
    {
        $interop = Interop::firstOrNew();

        DB::beginTransaction();
        try {
            $interop->saveConfigPkc($request);
            // return new InteropResource($interop);
            DB::commit();
            return new InteropResource($interop);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function saveConfig(InteropRequest $request)
    {
        DB::beginTransaction();
        try {
            $interop = (new Interop())->saveData($request);
            // return new InteropResource($interop);
            DB::commit();
            return new InteropResource($interop);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateConfig(InteropRequest $request, Interop $interop)
    {
        DB::beginTransaction();
        try {
            $interop->saveData($request);
            // return new InteropResource($interop);
            DB::commit();
            return new InteropResource($interop);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function showClientCredential(Interop $interop)
    {
        return response()->json(['data' => [
            'client_id' => $interop->oauthClient->id,
            'client_secret' => $interop->oauthClient->secret,
            'grant_type' => 'client_credentials',
        ]]);
    }
}
