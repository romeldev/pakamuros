<?php

namespace Modules\Laboratorio\Http\Controllers;

use App\Models\Paciente;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class LaboratorioController extends Controller
{
    public function BuscarComprobantesPorNroSerie(Request $request)
    {
        $serie = $request->serie;
        $correlativo = $request->nro_doc;
        $resultado = DB::connection("sqlsrv_sigh")->select("EXEC CajaComprobantePagoServiciosPorNroSerieNroDocumentoConexion ?,?", [$serie, $correlativo]);
        $resultado = collect($resultado);
        $groups = $resultado->groupBy('idOrdenPago');
        $comprobante = $groups->mapWithKeys(function ($group, $key) {
            $value = $group[0];
            $full_name = $value->ApellidoPaterno . " " . $value->ApellidoMaterno . " " . $value->PrimerNombre;
            $fecha = "";
            $paciente = null;
            if ($value->NroHistoriaClinica != null) {
                $paciente = Paciente::firstWhere('NroHistoriaClinica', $value->NroHistoriaClinica);
                $fecha = $paciente->FechaNacimiento;
                $full_name .= $paciente->SegundoNombre != null ? " $paciente->SegundoNombre" : '';
                $full_name .= $paciente->TercerNombre != null ? " $paciente->TercerNombre" : '';
                $fecha = Carbon::parse($fecha)->format('Y-m-d');
            }
            return [
                [
                    'idOrdenPago'        => $key, // $key is what we grouped by, it'll be constant by each  group of rows
                    'NroDocumento'       => strlen($value->DniPaciente) > 1 ? $value->DniPaciente : $value->DNI,
                    'IdPaciente'         => $value->IdPaciente ?? 0,
                    'NroHistoriaClinica' => $value->NroHistoriaClinica ?? 0,
                    'IdCuentaAtencion'   => $value->IdCuentaAtencion,
                    'FechaNacimiento'    => $fecha,
                    'IdTipoSexo'         => $value->NroHistoriaClinica != null ? ($paciente->IdTipoSexo == 2 ? 0 : 1) : 1,
                    'serie'              => $value->NroSerie,
                    'nro_doc'            => $value->NroDocumento,
                    'ApellidosNombres'   => $value->ApellidoPaterno != null ? $full_name : $value->RazonSocial,
                    'detalles'           => $group
                ]
            ];
        });
        return compact('comprobante');
    }
}
