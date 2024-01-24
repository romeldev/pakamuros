<?php

namespace Modules\Refcon\Http\Controllers;

use App\SIGH\Models\Common\Paciente;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Refcon\Http\Requests\BuscarPacienteRequest;
use Modules\Refcon\Http\Resources\BuscarPacienteResource;

class RefconController extends Controller
{
    public function buscarPaciente(BuscarPacienteRequest $request)
    {
        $data = Paciente::query()
            ->where('IdDocIdentidad', $request->IdTipoDocumento)
            ->where('NroDocumento', $request->NroDocumento)
            ->first();

        return new BuscarPacienteResource($data);
    }
}
