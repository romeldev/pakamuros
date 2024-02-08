<?php

namespace Modules\BancoSangre\Http\Controllers\Seleccion;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\BancoSangre\Events\SolicitudDonacionEvent;
use Modules\BancoSangre\Http\Requests\ExamFisReq;
use Modules\BancoSangre\Http\Resources\Seleccion\ExamenFisicoShowResources;
use Modules\BancoSangre\Models\ExamenFisico;

class ExamenFisicoController extends Controller
{
    public function store(ExamFisReq $request)
    {
        DB::beginTransaction();
        try {
            $examenFisico = ExamenFisico::find($request->id) ?? new ExamenFisico();
            $examenFisico = $examenFisico->storeOrUpdate($request->all());
            auditStore($examenFisico, 'REGISTRO');
            DB::commit();
            event(new SolicitudDonacionEvent($examenFisico->solicitud, 'examen-fisico','actualizo'));
            return response()->json(ExamenFisicoShowResources::make($examenFisico));
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json($th->getMessage(), 500);
        }
    }

    public function update(ExamFisReq $request, ExamenFisico $examenFisico)
    {
        $examenFisico->storeOrUpdate($request->all());
        auditStore($examenFisico, 'ACTUALIZO');
        event(new SolicitudDonacionEvent($examenFisico->solicitud, 'examen-fisico','actualizo'));
        return response()->json(ExamenFisicoShowResources::make($examenFisico));
    }

    public function show(ExamenFisico $examenFisico)
    {
        return response()->json(ExamenFisicoShowResources::make($examenFisico));
    }
}
