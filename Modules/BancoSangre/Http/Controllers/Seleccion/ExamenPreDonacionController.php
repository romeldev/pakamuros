<?php

namespace Modules\BancoSangre\Http\Controllers\Seleccion;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\BancoSangre\Events\SolicitudDonacionEvent;
use Modules\BancoSangre\Http\Requests\ExamPreDonReq;
use Modules\BancoSangre\Http\Resources\Seleccion\ExamenPreDonacionShowResource;
use Modules\BancoSangre\Models\ExamenPreDonacion;

class ExamenPreDonacionController extends Controller
{
    public function store(ExamPreDonReq $request)
    {
        DB::beginTransaction();
        try {
            $examenPreDonacion = ExamenPreDonacion::find($request->id) ?? new ExamenPreDonacion();
            $examenPreDonacion = $examenPreDonacion->storeOrUpdate($request->all());
            auditStore($examenPreDonacion, 'REGISTRO');
            DB::commit();
            event(new SolicitudDonacionEvent($examenPreDonacion->solicitud, 'pre-donacion','actualizo'));
            return response()->json(ExamenPreDonacionShowResource::make($examenPreDonacion));
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json($th->getMessage(), 500);
        }
    }

    public function update(ExamPreDonReq $request, ExamenPreDonacion $examenPreDonacion)
    {
        $examenPreDonacion->storeOrUpdate($request->all());
        auditStore($examenPreDonacion, 'ACTUALIZO');
        event(new SolicitudDonacionEvent($examenPreDonacion->solicitud, 'pre-donacion','actualizo'));
        return response()->json(ExamenPreDonacionShowResource::make($examenPreDonacion));
    }

    public function show(ExamenPreDonacion $examenPreDonacion)
    {
        return response()->json(ExamenPreDonacionShowResource::make($examenPreDonacion));
    }
}
