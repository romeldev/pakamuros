<?php

namespace Modules\Common\Http\Controllers;

use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\Maestra\EstablecimientoNoMinsa;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Common\Http\Resources\Search\EstablecimientoNoMinsaResource;
use Modules\Common\Http\Resources\Search\EstablecimientoResource;
use Modules\Common\Http\Resources\Search\PacienteResource;

class SearchController extends Controller
{

    public function index(Request $request)
    {
        $func = $request->func;
        try {
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }


    public function pacientes(Request $request)
    {
        $esNumero = preg_match('/^\d{8,12}$/', $request->BuscarTexto)===1;


        $data = Paciente::query()
            ->when($esNumero, function ($query) use ($request) {
                return $query->where('NroDocumento', $request->BuscarTexto);
            }, function ($query) use ($request) {
                $apellidosNombres = str_replace(' ', '', $request->BuscarTexto);
                return $query->whereRaw("concat(ApellidoPaterno, ApellidoMaterno, PrimerNombre, SegundoNombre) like '%$apellidosNombres%'");
            })
            ->orderBy('ApellidoPaterno')
            ->orderBy('ApellidoMaterno')
            ->orderBy('PrimerNombre')
            ->orderBy('SegundoNombre')
            ->paginate($request->itemsPerPage ?? 10);

        return PacienteResource::collection($data);
    }


    public function establecimientos(Request $request)
    {

        $esMinsa = $request->NoMinsa==='false' || $request->NoMinsa=='0';

        if ($esMinsa) {
            $data = Establecimiento::query()
                ->with(['Distrito.Provincia.Departamento'])
                ->when($request->IdDepartamento, function($q) use ($request) {
                    $q->whereHas('Distrito.Provincia', function($q) use ($request) {
                        $q->where('IdDepartamento', $request->IdDepartamento);
                    });
                })
                ->when($request->IdProvincia, function($q) use ($request) {
                    $q->whereHas('Distrito', function($q) use ($request) {
                        $q->where('IdProvincia', $request->IdProvincia);
                    });
                })
                ->when($request->IdDistrito, function($q) use ($request) {
                    $q->where('IdDistrito', $request->IdDistrito);
                })
                ->when($request->Nombre, function($q) use ($request) {
                    $q->where('Nombre', 'like', "%{$request->Nombre}%");
                })
                ->when($request->Codigo, function($q) use ($request) {
                    $q->where('Codigo', $request->Codigo);
                })
                ->paginate($request->itemsPerPage ?? 10);

            return EstablecimientoResource::collection($data);
        }else {
            $data = EstablecimientoNoMinsa::query()
                ->with(['Distrito.Provincia.Departamento'])
                ->when($request->IdDepartamento, function($q) use ($request) {
                    $q->whereHas('Distrito.Provincia', function($q) use ($request) {
                        $q->where('IdDepartamento', $request->IdDepartamento);
                    });
                })
                ->when($request->IdProvincia, function($q) use ($request) {
                    $q->whereHas('Distrito', function($q) use ($request) {
                        $q->where('IdProvincia', $request->IdProvincia);
                    });
                })
                ->when($request->IdDistrito, function($q) use ($request) {
                    $q->where('IdDistrito', $request->IdDistrito);
                })
                ->when($request->Nombre, function($q) use ($request) {
                    $q->where('Nombre', 'like', "%{$request->Nombre}%");
                })
                ->when($request->Codigo, function($q) use ($request) {
                    $q->where('Codigo', $request->Codigo);
                })
                ->paginate($request->itemsPerPage ?? 10);
    
            return EstablecimientoNoMinsaResource::collection($data);
        }
    }
}
