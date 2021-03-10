<?php

namespace App\Http\Controllers\Caja;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Facturacion\IntegracionFacturacionController;
use App\Jobs\NuevoComprobante;
use App\Models\Caja\CajaGestion;
use App\Models\Facturacion\CajaComprobantePago;
use App\Models\Facturacion\HGJFacturacionElectronicaControl;
use App\Models\Facturacion\Paciente;
use App\Models\Facturacion\Proveedor;
use Barryvdh\DomPDF\Facade as PDF;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mpdf\HTMLParserMode;
use Mpdf\Mpdf;

class CajaController extends Controller
{
    public function getCajaAperturada(Request $request)
    {
        try
        {
            $idCajero         = $request->IdEmpleado;
            $cajaGestion    = CajaGestion::where('IdCajero', $idCajero)->where('EstadoLote', 'A')->orderBy('FechaApertura', 'desc')->first();
            if($cajaGestion)
            {
                return ['status' => 200, 'message' => 'OK', 'resultado' => $cajaGestion];
            } else {
                throw new \Exception("No cuenta con una caja aperturada en este momento.");
            }
        }
        catch (\Exception $e)
        {
            return ['status' => 500, 'message' => $e->getMessage()];
        }

    }

    public function buscarComprobante(Request $request)
    {
        try {
            $serie          = strtoupper($request->serie);
            $correlativo    = str_pad($request->correlativo, 8, "0", STR_PAD_LEFT);
            $comprobante    = CajaComprobantePago::where('NroSerie', $serie)->where('NroDocumento', $correlativo)->first();

            if($comprobante)
            {
                if($comprobante->IdEstadoComprobante == 4)
                {
                    return ['status' => 200, 'message' => "OK", 'resultado' => $comprobante];
                }
                else
                {
                    throw new \Exception("El comprobante ya ha sido anulado.");
                }
            }
            else
            {
                throw new \Exception("No se ha encontrado el comprobante");
            }
        }
        catch (\Exception $e)
        {
            return ['status' => 500, 'message' => $e->getMessage()];
        }

    }

    public function registrarNotaCredito(Request $request)
    {
        $idCajero           = $request->IdEmpleado;
        $idGestionCaja      = $request->IdGestionCaja;
        $idComprobantePago  = $request->IdComprobantePago;
        $idTipoNota         = $request->IdTipoNota;
        $motivoNota         = $request->motivoNota;

        try
        {
            $objetoFacturador = new IntegracionFacturacionController();
            $respuesta = $objetoFacturador->newCreditNote($idComprobantePago, $idTipoNota, $motivoNota, $idCajero, $idGestionCaja);
            return ['status' => 200, 'message' => "OK", 'resultado' => json_decode($respuesta)];
        }
        catch (\Exception $e)
        {
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }

    private function getCajeros()
    {
        $query = "select IdEmpleado, ApellidoPaterno, ApellidoMaterno, Nombres from SIGH.dbo.Empleados
                  where IdEmpleado in (select distinct IdCajero from CajaGestion)";
        $cajeros = DB::connection("sqlsrv_sigh")->select($query);
        foreach ($cajeros as $cajero) {
            $cajero->id = $cajero->IdEmpleado;
            $cajero->value = strtoupper($cajero->ApellidoPaterno . " " . $cajero->ApellidoMaterno . ", " . $cajero->Nombres);
        }
        return $cajeros;
    }
}
