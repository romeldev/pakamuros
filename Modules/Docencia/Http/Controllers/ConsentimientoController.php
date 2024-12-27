<?php

namespace Modules\Docencia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Docencia\Http\Resources\ConsentimientoResource;
use Modules\Docencia\Models\Consentimiento;

class ConsentimientoController extends Controller
{

    public function index(Request $request)
    {   
        $data = Consentimiento::with([
            'Servicio:IdServicio,Nombre',
            'Paciente:IdPaciente,ApellidoPaterno,ApellidoMaterno,PrimerNombre,SegundoNombre,TercerNombre,IdDocIdentidad,NroDocumento,NroHistoriaClinica',
            'Paciente.DocIdentidad',
            'UsuarioRegistra:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres',
            'UsuarioModifica:IdEmpleado,ApellidoPaterno,ApellidoMaterno,Nombres',
        ])->paginate($request->itemsPerPage);

        return ConsentimientoResource::collection($data);
    }


    public function create()
    {
        return view('docencia::create');
    }


    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        return view('docencia::show');
    }


    public function edit($id)
    {
        return view('docencia::edit');
    }


    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
