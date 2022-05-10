<?php

namespace App\Http\Controllers\Emergencia;

use App\Http\Controllers\Controller;
use App\Http\Resources\Emer\AdmisionResource;
use App\Models\Atencion;
use Illuminate\Http\Request;

class AdmisionController extends Controller
{
    public function filter(Request $request)
    {
        return [];
    }
    public function records(Request $request)
    {
        $dataQ = $this->getRecords();

        return AdmisionResource::collection($dataQ->paginate($request->per_page));
    }
    private function getRecords()
    {
        $data = Atencion::whereHas('tipoServicio', function ($query) {
            $query->whereIn('IdTipoServicio', [2, 4]);
        })->OrderBy('IdAtencion','desc');

        return $data;
    }
}
