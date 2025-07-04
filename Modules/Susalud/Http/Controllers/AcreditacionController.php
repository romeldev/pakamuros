<?php

namespace Modules\Susalud\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Request;
use Modules\Susalud\Http\Resources\AcreditacionResource;
use Modules\Susalud\Models\Acreditacion;

class AcreditacionController extends Controller
{
    public function index(Request $request)
    {
        $data = Acreditacion::query()
            // ->with([
            //     'Paciente',
            // ])
            ->orderBy('CREATED_AT', 'desc')
            ->paginate($request->itemsPerPage ?? 10);

        return AcreditacionResource::collection($data);
    }
}
