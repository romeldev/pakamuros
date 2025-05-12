<?php

namespace Modules\Common\Http\Controllers;

use App\SIGH\Models\Common\Auditoria;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Common\Http\Resources\AuditoriaResource;
class AuditoriaController extends Controller
{
    public function index(Request $request)
    {
        $data = Auditoria::query()
            ->when($request->Fecha, function ($query, $value) {
                $query->whereDate('FechaHora', $value);
            })
            ->when($request->Tabla, function ($query, $value) {
                // $query->where('Tabla', $value);
                $query->where('Tabla', 'like', "%{$value}%");
            })
            ->when($request->IdRegistro, function ($query, $value) {
                $query->where('IdRegistro', $value);
            })
            ->when($request->Accion, function ($query, $value) {
                $query->where('Accion', $value);
            })
            ->when($request->IdEmpleado, function ($query, $value) {
                $query->where('IdEmpleado', $value);
            })
            ->orderBy('IdAuditoria', 'desc')
            ->paginate($request->itemsPerPage?? 10);

        return AuditoriaResource::collection($data);
    }

    public function show(Auditoria $auditoria)
    {
        return new AuditoriaResource($auditoria);
    }
}
