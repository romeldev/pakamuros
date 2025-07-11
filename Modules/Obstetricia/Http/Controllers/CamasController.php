<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Enfermeria\Models\Cama;
use Modules\Enfermeria\Models\Servicio;
use Modules\Enfermeria\Models\TipoCama;
use Modules\Enfermeria\Models\EstadoCama;
use Modules\Enfermeria\Models\TipoServicio;
use Illuminate\Validation\ValidationException;
use Modules\Enfermeria\Http\Requests\CamaRequest;
use Modules\Enfermeria\Models\TipoCondicionOcupacion;
use Modules\Hospitalizacion\Http\Controllers\HelperController;

class CamasController extends Controller
{

    public function index()
    {
        $response = [
            "tipoServicioLista" => TipoServicio::getAll(),
            "serviciosLista"    => TipoServicio::getServiciosOrderByEspecialidad(2)
        ];
        return $response;
    }

    public function listado(int $IdServicioPropietario)
    {
        return Servicio::find($IdServicioPropietario)->camas;
    }

    public function modal_data()
    {
        $servicios = TipoServicio::getServiciosOrderByEspecialidad(2);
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

    public function store(Request $request)
    {
        $request->validate(CamaRequest::store(), [], CamaRequest::atributos());
        try
        {
            $cama = Cama::registrar($request->all());
            return HelperController::response(200, "Registrado satisfactoriamente", ["cama" => $cama]);
        } catch (\Exception $e)
        {
            return HelperController::response(500, "Ha ocurrido un error: {$e->getMessage()}", ["error" => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        return Cama::find($id);
    }

    public function update(Request $request, $id)
    {
        $request->validate(CamaRequest::update(), [], CamaRequest::atributos());
        try
        {
            //Validaciones sobre la cama
            $dbCama = Cama::find($id);
            if($request->IdEstadoCama != 2 && $dbCama->IdEstadoCama == 2)
            {
                throw new \ErrorException("La cama se encuentra ocupada, no puedes cambiar el estado");
            }

            $cama = Cama::modificar($request->all(), $id);
            return HelperController::response(200, "Actualización satisfactoria", ["cama" => $cama]);

        } catch (\Exception $e)
        {
            return HelperController::response(500, "Ha ocurrido un error: {$e->getMessage()}", ["error" => $e->getMessage()]);
        }
    }

    public function destroy(Request $request, $id)
    {
        $request->validate(CamaRequest::destroy(), [], CamaRequest::atributos());
        try
        {
            $cama = Cama::baja($id);
            return HelperController::response(200, "Baja satisfactoria", ["cama" => $cama]);
        } catch (\Exception $e)
        {
            return HelperController::response(500, "Ha ocurrido un error: {$e->getMessage()}", ["error" => $e->getMessage()]);
        }
    }
}
