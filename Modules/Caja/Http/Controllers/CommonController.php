<?php

namespace Modules\Caja\Http\Controllers;

use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Maestra\TipoNumeracionHistoria;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Caja\Http\Resources\GestionResource;
use Modules\Caja\Http\Resources\RecetaResource;
use Modules\Caja\Models\Caja;
use Modules\Caja\Models\CajaGestion;
use Modules\Caja\Models\CajaTurno;
use Modules\Caja\Models\TipoComprobante;

class CommonController extends Controller
{

    public function index(Request $request)
    {
        $func = $request->service;
        try {
            if (!function_exists($func)) {
                return $this->$func($request);
            }
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    private function getMetaCRUDApertura()
    {
        $data = [];
        $data['cajas'] = Caja::DisplaySelect();
        $data['turnos'] = CajaTurno::DisplaySelect();

        return $data;
    }

    private function getMetaCRUDComprobante()
    {
        $data = [];
        $data['tipos_nro_hc'] = TipoNumeracionHistoria::DisplaySelect();
        $data['tipos_operacion'] = [
            ['value' => 1, 'text' => 'NUEVO PAGO CON HC/CUENTA'],
            ['value' => 2, 'text' => 'PAGA ORDEN EXISTENTE (SERV/FARM)'],
            ['value' => 3, 'text' => 'ANULAR COMPROBANTE'],
            ['value' => 4, 'text' => 'PAGAR CUENTA TOTAL (SERV/FARM)'],
            ['value' => 5, 'text' => 'PAGOS ADMINIST/SERVICIOS INTEMEDIOS'],
        ];
        $data['puntos_carga'] = [
            ['value' => 1, 'text' => 'TODOS'],
            ['value' => 2, 'text' => 'LABORATORIO'],
            ['value' => 3, 'text' => 'RAYOS X'],
            ['value' => 4, 'text' => 'TOMOGRAFIA'],
            ['value' => 5, 'text' => 'ECOG.GENERAL'],
            ['value' => 6, 'text' => 'ECOG.OBSTETRICA'],
        ];
        $data['tipos_plan'] = [
            ['value' => 1, 'text' => 'CLINICAS PAGANTES'],
            ['value' => 2, 'text' => 'LEY DE EMERGENCIA'],
            ['value' => 3, 'text' => 'PART.EME-HOSP'],
            ['value' => 4, 'text' => 'PARTICULAR'],
        ];

        //$data['tipos_doc'] = TipoComprobante::DisplaySelect();

        return $data;
    }

    public function getCajaAperturada()
    {
        try {
            $idCajero         = auth()->user()->IdEmpleado;
            $cajaGestion      = CajaGestion::with('caja.documentos', 'turno')
                ->where('IdCajero', $idCajero)
                ->where('EstadoLote', 'A')
                ->orderBy('FechaApertura', 'desc')->first();
            if ($cajaGestion) {
                $cajaGestion = new GestionResource($cajaGestion);
                return response()->json($cajaGestion);
            } else {
                throw new \Exception("No cuenta con una caja aperturada en este momento.");
            }
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    /*public function getMetaEstadoCaja(Request $request)
    {
        try {
            $cajaId         = $request->IdCaja;
            $cajaGestion      = CajaGestion::where('IdCaja', $cajaId)->whereNull()->orderBy('FechaApertura', 'desc')->first();
            if ($cajaGestion) {
                $caja             = Caja::find($cajaGestion->IdCaja);
                $cajaGestion->Descripcion = $caja->Descripcion;
                return response()->json($cajaGestion);
            } else {
                throw new \Exception("No cuenta con una caja aperturada en este momento.");
            }
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }*/

    public function getRecetaPedientePago(Request $request)
    {
        $idReceta = $request->idReceta;
        $receta = Receta::with(['estado','puntoCarga','atencion.paciente', 'detalles' => function ($query) {
            return $query->with('detalleItem')->whereHas('detalleItem');
        }])->whereHas('detalles.detalleItem')
            ->find($idReceta);
        if ($receta) {
            return response()->json(new RecetaResource($receta));
        } else {
            throw new \Exception("No se encontró la receta.");
        }
        //$receta = DB::connection("sqlsrv_sigh")->select("exec RecetasConCabeceraYdetalleSoloCpt ?", [$idReceta]);
        //return response()->json($receta);
    }
}
