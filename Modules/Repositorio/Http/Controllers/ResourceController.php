<?php

namespace Modules\Repositorio\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Repositorio\Http\Resources\FhirSyncResource;
use Modules\Repositorio\Models\FhirSync;

class ResourceController extends Controller
{
    public function index(Request $request)
    {
        $data = FhirSync::query()
            ->when($request->entity_type, function ($query) use ($request) {
                $query->where('entity_type', $request->entity_type);
            })
            ->when($request->entity_id, function ($query) use ($request) {
                $query->where('entity_id', $request->entity_id);
            })
            ->when($request->res_type, function ($query) use ($request) {
                $query->where('res_type', $request->res_type);
            })
            ->when($request->res_id, function ($query) use ($request) {
                $query->where('res_id', $request->res_id);
            })
            ->when($request->status, function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->server_id, function ($query) use ($request) {
                $query->where('server_id', $request->server_id);
            })
            ->paginate($request->items_per_page ?? 10);

        return FhirSyncResource::collection($data);
    }
}
