<?php

namespace Modules\Log\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Log\Models\ExternalApiStat;

class LogController extends Controller
{

    public function externalApiStats(Request $request)
    {
        $type = 'hour';
        $firstDate = now()->subDay(0)->startOfDay();
        $lastDate = now()->subDay(0);

        $serviceNames = ExternalApiStat::select('service_name')->distinct()->pluck('service_name');

        $allResults = ExternalApiStat::whereDate('requested_at', $firstDate->format('Y-m-d'))->get();

        $stats = [];


        // build labels
        $labels = [];
        $current = $firstDate->copy();
        while ($current->lessThanOrEqualTo($lastDate)) {

            $dt = $current->copy()->startOfHour(); // type = hour
            $labels[] = [
                'dt' => $dt,
                'text' => $dt->format('H:i'),
            ];
            $current->addHour(); // type = hour
        }
        // dd($labels);

        // build datasets
        $services = [];
        foreach ($serviceNames as $serviceName) {
            $serviceResults = $allResults->where('service_name', $serviceName);
            $current = $firstDate->copy();

            $serviceRecords = [];

            foreach($labels as $label) {
                $serviceRecords[] = $serviceResults->sum(function ($result) use ($label) {
                    return $result->requested_at->isSameHour($label['dt']) ? 1 : 0; // isSameHour when type = hour
                });
            }
            $services[] = [
                'name' => $serviceName,
                'records' => $serviceRecords,
            ];
        }

        return response()->json([
            'labels' => $labels,
            'services' => $services,
        ]);
    }

    // public function externalApiStats(Request $request)
    // {
    //     $firstDate = now()->startOfDay();
    //     $lastDate = now();

    //     $results = ExternalApiStat::whereDate('requested_at', $firstDate->format('Y-m-d'))
    //         ->where('service_name', 'reniec')
    //         ->get();



    //     $hours = [];
    //     $requests = [];

    //     $lastResult = $results->last();

    //     if ($lastResult) {

    //         $current = $firstDate->copy();

    //         while ($current->lessThanOrEqualTo($lastDate)) {
    //             $hours[] = $current->format('H:00');
    //             $requests[] = $results->sum(function ($result) use ($current) {
    //                 return $result->requested_at->isSameHour($current) ? 1 : 0;
    //             });
    //             $current->addHour();
    //         }
    //     }

    //     return response()->json([
    //         'hours' => $hours,
    //         'requests' => $requests,
    //     ]);
    // }
}
