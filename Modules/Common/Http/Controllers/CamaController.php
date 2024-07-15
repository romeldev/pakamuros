<?php

namespace Modules\Common\Http\Controllers;

use App\Events\GenericEvent;
use App\SIGH\Models\Common\Cama;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\DesocuparCamaRequest;
use Modules\Common\Http\Resources\CamaResource;

class CamaController extends Controller
{
    public function index(Request $request)
    {
        $data = Cama::with([
            'Paciente',
            'EstadoCama',
            'TIpoCama',
        ])
        ->when($request->IdTipoServicio, function($q, $value) {
            $q->whereHas('ServicioPropietario', function($q) use ($value) {
                $q->where('IdTipoServicio', $value);
            });
        })
        ->when($request->IdServicio, function($q, $value) {
            $q->where('IdServicioPropietario', $value);
        })
        ->get();

        return CamaResource::collection($data);
    }

    public function ocupar(Cama $cama)
    {
        dd('ocupar capa....');
    }

    public function desocupar(Cama $cama)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            Cama::desocupar2($cama->IdCama);
            $cama->refresh();
            $data = new CamaResource($cama);
            GenericEvent::dispatch('auth', 'cama-desocupar', $data);
            return new CamaResource($data);
            DB::connection('sigh')->commit();
            return new CamaResource($data);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
