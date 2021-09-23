<?php

namespace Modules\Hospitalizacion\Http\Controllers;

use App\Http\Requests\TrasiegoRequest;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Hospitalizacion\Entities\Atencion;
use Modules\Hospitalizacion\Entities\Cama;
use Modules\Hospitalizacion\Entities\Empleado;
use Modules\Hospitalizacion\Entities\EstadoCama;
use Modules\Hospitalizacion\Entities\Medico;
use Modules\Hospitalizacion\Entities\Paciente;
use Modules\Hospitalizacion\Entities\Servicio;
use Modules\Hospitalizacion\Entities\TipoCama;
use Modules\Hospitalizacion\Entities\TipoCondicionOcupacion;
use Modules\Hospitalizacion\Entities\TipoServicio;
use Modules\Hospitalizacion\Http\Requests\CamaRequest;

class CamasController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $response = [
            "tipoServicioLista" => TipoServicio::getAll(),
            "serviciosLista"    => TipoServicio::getServiciosOrderByEspecialidad(3)
        ];
        return $response;
    }

    public function listado(int $IdServicioPropietario)
    {
        return Servicio::find($IdServicioPropietario)->camas;
    }

    public function modal_data()
    {
        $servicios = TipoServicio::getServiciosOrderByEspecialidad(3);
        $response = [
            "tipoServicioLista"             => TipoServicio::getAll(),
            "servicioPropietarioLista"      => $servicios,
            "servicioActualLista"           => $servicios,
            "servicioNuevoLista"            => $servicios,
            "tipoCamaLista"                 => TipoCama::get(),
            "estadoCamaLista"               => EstadoCama::get(),
            "condicionOcupacionLista"       => TipoCondicionOcupacion::get(),
        ];
        return $response;
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $this->validate($request, CamaRequest::store(), [], CamaRequest::atributos());
        try
        {

        } catch (\Exception $e)
        {
            return HelperController::response(500, "Ha ocurrido un error", ["error" => $e->getMessage()]);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return Cama::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('hospitalizacion::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
