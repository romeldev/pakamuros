<?php

namespace Modules\SIS\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Routing\Controller;

use Modules\SIS\Http\Requests\MonitorRequest;
use Modules\SISPRO\Models\Paquete;

class MonitorController extends Controller
{
    public function index(MonitorRequest $request)
    {
        $startDate = Carbon::parse($request->desde);
        $endDate = Carbon::parse($request->hasta);

        $paquetes = Paquete::query()
        ->where('Provider', 'SETISIS')
        ->whereHas('PackageProcess', function($query) use ($startDate, $endDate) {
            $query->where('SentStatus', 'OK')
            ->whereDate('SentAt', '>=', $startDate)
            ->whereDate('SentAt', '<=', $endDate);
        })
        ->with(['PackageProcess', 'Resumen'])
        ->get();

        $data = $this->getFuasEnviados($startDate, $endDate, $paquetes);

        return response()->json($data);
    }

    public function getFuasEnviados($startDate, $endDate, $paquetes)
    {
        $date = $startDate->copy();

        $data = [];

        while ($date->lte($endDate)) {
            $paquetesEnviados = $paquetes->filter(function($item) use ($date) {
                return $item->PackageProcess->SentAt->isSameDay($date);
            });

            $cantAtenciones = $paquetesEnviados->sum(function($item) {
                return $item->Resumen->CantATE;
            });

            $data[$date->format('Y-m-d')] = [
                'atenciones' => $cantAtenciones,
                'paquetes' => $paquetesEnviados->count(),
                'recepcionada' => $paquetesEnviados->sum(function($item) {
                    $carga = $item->PackageProcess->CheckResponse['data']['carga'] ?? [];
                    return $carga['recepcionada'] ?? 0;
                }),
                'observada' => $paquetesEnviados->sum(function($item) {
                    $carga = $item->PackageProcess->CheckResponse['data']['carga'] ?? [];
                    return $carga['observada'] ?? 0;
                }),
            ];

            $date->addDay();
        }

        return $data;
    }
}
