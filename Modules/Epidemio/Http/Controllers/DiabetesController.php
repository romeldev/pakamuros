<?php

namespace Modules\Epidemio\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\SIGH\Models\Common\Atencion;
use Modules\Epidemio\Http\Requests\DiabetesRequest;
use Modules\Epidemio\Http\Resources\Diabetes\AtencionShowResource;

class DiabetesController extends Controller
{
    public function index()
    {
        return [];
    }

    public function store(DiabetesRequest $request)
    {
        dd($request->all());
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }

    public function atencion(Atencion $cuenta)
    {
        $cuenta->load([
            'AtencionCe',
            'EpiPaciente.CePorDiabetes12Meses',
            'EpiPaciente.HospPorDiabetes12Meses',

            'medicoIngreso.empleado',
            'RecetasServ',
        ]);

        return response()->json(AtencionShowResource::make($cuenta));
    }
}
