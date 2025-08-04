<?php

namespace Modules\Common\Http\Controllers;

use App\Services\SystemUpdateService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Resources\SistemaParametroResource;
use Modules\Common\Http\Resources\SistemaResource;
use Modules\Common\Models\Parametro;
use Modules\Common\Models\Sistema;

class SistemaController extends Controller
{
    public function show()
    {
        $sistema = new Sistema();

        return new SistemaResource($sistema);
    }

    public function updateGeneral(Request $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $sistema = new Sistema();
            $sistema->saveGeneral($request);
            // return response()->json(['data' => $sistema->General]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $sistema->General]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateReniec(Request $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $sistema = new Sistema();
            $sistema->saveReniec($request);
            // return response()->json(['data' => $sistema->Reniec]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $sistema->Reniec]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateLogos(Request $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $sistema = new Sistema();
            $sistema->saveLogos($request);
            // return response()->json(['data' => $sistema->Logos]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $sistema->Logos]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateConsultaSis(Request $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $sistema = new Sistema();
            $sistema->saveConsultaSis($request);
            // return response()->json(['data' => $sistema->ConsultaSis]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $sistema->ConsultaSis]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateFacturacion(Request $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $sistema = new Sistema();
            $sistema->saveFacturacion($request);
            // return response()->json(['data' => $sistema->Facturacion]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $sistema->Facturacion]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateSoasis(Request $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $sistema = new Sistema();
            $sistema->saveSoasis($request);
            // return response()->json(['data' => $sistema->Soasis]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $sistema->Soasis]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateRefcon(Request $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $sistema = new Sistema();
            $sistema->saveRefcon($request);
            // return response()->json(['data' => $sistema->Refcon]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $sistema->Refcon]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateDiabetes(Request $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $sistema = new Sistema();
            $sistema->saveDiabetes($request);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $sistema->Diabetes]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function parametros()
    {
        $data = Parametro::where('Manual', true)
            ->orderBy('Tipo', 'asc')
            ->orderBy('ValorTexto', 'asc')
            ->get();

        return SistemaParametroResource::collection($data);
    }

    public function updateParametro(Request $request, Parametro $parametro)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $parametro->Valor = $request->Valor;
            $parametro->save();
            // return new SistemaParametroResource($parametro);
            DB::connection('sigh')->commit();
            return new SistemaParametroResource($parametro);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updatePkCenter(Request $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $sistema = new Sistema();
            $sistema->savePkCenter($request);
            // return response()->json(['data' => $sistema->PkCenter]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $sistema->PkCenter]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function checkUpdates(Request $request)
    {
        $systemUpdateService = new SystemUpdateService();
        $res = $systemUpdateService->checkForUpdates();
        return response()->json($res);
    }

    public function makeUpdates(Request $request)
    {
        $systemUpdateService = new SystemUpdateService();
        // dd('making updates');
        $res = $systemUpdateService->update();
        return response()->json($res);
    }

    public function updateArfsis(Request $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $sistema = new Sistema();
            $sistema->saveArfsis($request);
            // return response()->json(['data' => $sistema->Arfsis]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $sistema->Arfsis]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateMigraciones(Request $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $sistema = new Sistema();
            $sistema->saveMigraciones($request);
            // return response()->json(['data' => $sistema->Arfsis]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $sistema->Migraciones]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateHisMinsa(Request $request)
    {   
        DB::connection('sigh')->beginTransaction();
        try {
            $sistema = new Sistema();
            $sistema->saveHisMinsa($request);
            // return response()->json(['data' => $sistema->Arfsis]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $sistema->HisMinsa]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }

    }

    public function updateFirma(Request $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $sistema = new Sistema();
            $sistema->saveFirma($request);
            // return response()->json(['data' => $sistema->Firma]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $sistema->Firma]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateCore(Request $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $sistema = new Sistema();
            $sistema->saveCore($request);
            // return response()->json(['data' => $sistema->Core]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $sistema->Core]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateSusalud(Request $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $sistema = new Sistema();
            $sistema->saveSusalud($request);
            // return response()->json(['data' => $sistema->Susalud]);
            DB::connection('sigh')->commit();
            return response()->json(['data' => $sistema->Susalud]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
