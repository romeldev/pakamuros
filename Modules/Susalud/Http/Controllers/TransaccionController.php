<?php

namespace Modules\Susalud\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Modules\Susalud\Http\Resources\TransaccionResource;
use Modules\Susalud\Models\Transaccion;

class TransaccionController extends Controller
{
    public function index(Request $request)
    {
        $data = Transaccion::query()
            ->when($request->createdAt, function ($query, $value) {
                return $query->whereDate('CREATED_AT', $value);
            })
            ->when($request->reqCode, function ($query, $value) {
                return $query->where('REQ_CODE', $value);
            })
            ->when($request->soloErrores, function ($query) {
                return $query->whereNotNull('ERROR');
            })
            ->orderBy('CREATED_AT', 'desc')
            ->paginate($request->itemsPerPage ?? 10);

        return TransaccionResource::collection($data);
    }

    public function show(Transaccion $transaccion)
    {
        return new TransaccionResource($transaccion);
    }

}
