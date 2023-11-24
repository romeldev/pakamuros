<?php

namespace Modules\Common\Http\Controllers;

use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Maestra\Distrito;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Common\Http\Resources\Search\DiagnosticoResource;
use Modules\Common\Http\Resources\Search\DistritoResource;

class SearchController extends Controller
{
    public function diagnosticos(Request $request)
    {
        $data = Diagnostico::query()
            ->when($request->Codigo, function ($q) use ($request) {
                $q->where('CodigoCIE10', $request->Codigo);
            })
            ->when($request->Descripcion, function ($q) use ($request) {
                $q->where('Descripcion', 'like', "%{$request->Descripcion}%");
            })
            ->paginate($request->itemsPerPage ?? 10);

        return DiagnosticoResource::collection($data);
    }


    public function distritos(Request $request)
    {
        $data = Distrito::with('Provincia.Departamento')
            ->when($request->Codigo, function ($q) use ($request) {
                $q->where('CodigoCIE10', $request->Codigo);
            })
            ->when($request->IdProvincia, function ($q) use ($request) {
                $q->where('IdProvincia', $request->IdProvincia);
            })
            ->when($request->Distrito, function ($q) use ($request) {
                $q->where('Nombre', 'like', "%{$request->Distrito}%");
            })
            ->when($request->IdDepartamento, function ($q) use ($request) {
                $q->whereHas('Provincia', function ($q) use ($request) {
                    $q->where('IdDepartamento', $request->IdDepartamento);
                });
            })
            ->paginate($request->itemsPerPage ?? 10);

        return DistritoResource::collection($data);
    }
}
