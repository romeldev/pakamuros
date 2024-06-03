<?php

namespace Modules\SISPRO\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\SISPRO\Http\Requests\ConfigFuaRequest;
use Modules\SISPRO\Http\Resources\ConfigFuaResource;
use Modules\SISPRO\Models\Generador;
use Modules\SISPRO\Models\GeneradorDesk;

class SisController extends Controller
{
    public function configFua()
    {
        return new ConfigFuaResource([]);
    }

    public function saveConfigFua(ConfigFuaRequest $request)
    {
        $generadorWeb = Generador::firstOrNew();
        $generadorWeb->NumeroInicial = fill($request->CorreWeb['Inicial'], '0', '8');
        $generadorWeb->NumeroFinal = fill($request->CorreWeb['Final'], '0', '8');
        $generadorWeb->UltimoGenerado = fill($request->CorreWeb['Actual'], '0', '8');
        $generadorWeb->save();

        $generadorDesk = GeneradorDesk::firstOrNew();
        $generadorDesk->FuaNumeroInicial = fill($request->CorreDesk['Inicial'], '0', '8');
        $generadorDesk->FuaNumeroFinal = fill($request->CorreDesk['Final'], '0', '8');
        $generadorDesk->FuaUltimoGenerado = fill($request->CorreDesk['Actual'], '0', '8');
        $generadorDesk->save();

        return new ConfigFuaResource([]);
    }
}
