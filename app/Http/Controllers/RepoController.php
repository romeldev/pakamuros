<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\SIGH\SIGHCommon\Paciente;
use Modules\Emergencia\Http\Resources\PacienteShowResource;

class RepoController extends Controller
{
    public function index(Request $request)
    {
        $func = $request->service;
        try {
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function buscarPacientePorDocumento(Request $request)
    {
        $request->validate([
            'IdDocIdentidad' => 'required',
            'NroDocumento' => 'required',
        ]);

        $paciente = Paciente::where([
            'IdDocIdentidad' => $request->IdDocIdentidad,
            'NroDocumento' => $request->NroDocumento,
        ])->first();

        return new PacienteShowResource($paciente);
    }
}
