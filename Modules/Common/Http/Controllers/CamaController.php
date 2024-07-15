<?php

namespace Modules\Common\Http\Controllers;

use App\SIGH\Models\Common\Cama;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Common\Http\Resources\CamaResource;

class CamaController extends Controller
{
    public function index(Request $request)
    {
        $data = Cama::with([
            'Paciente'
        ])->get();

        return CamaResource::collection($data);
    }
}
