<?php

namespace Modules\Susalud\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Request;
use Modules\Susalud\Http\Resources\AcreditacionResource;
use Modules\Susalud\Models\Acreditacion;
use Modules\Susalud\Services\AcreditacionService;

class AcreditacionController extends Controller
{
    protected AcreditacionService $acreditacionService;

    public function __construct(AcreditacionService $acreditacionService)
    {
        $this->acreditacionService = $acreditacionService;
    }

    public function index(Request $request)
    {
        $data = Acreditacion::query()
            ->with([
                'Iafas',
            ])
            ->orderBy('CREATED_AT', 'desc')
            ->paginate($request->itemsPerPage ?? 10);

        return AcreditacionResource::collection($data);
    }

    public function reporte(Acreditacion $acreditacion)
    {
        return $this->acreditacionService->reporte($acreditacion);
    }
}
