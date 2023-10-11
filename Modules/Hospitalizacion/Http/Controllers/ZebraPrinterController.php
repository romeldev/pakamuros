<?php

namespace Modules\Hospitalizacion\Http\Controllers;

use App\Classes\ImageReport;
use App\Classes\MPDFClass;
use App\Models\Atencion;
use App\Models\Auditoria;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Hospitalizacion\Entities\AtencionEstanciaHospitalaria;

class ZebraPrinterController extends Controller
{
    public function print(Atencion $atencion, Request $request)
    {
        $etapa = $request->etapa ?? 'adulto';
        $estancia = null;
        $data['is_estancia'] = false;
        if ($request->idEstancia) {
            $estancia = AtencionEstanciaHospitalaria::find($request->idEstancia);
            if ($estancia->Secuencia > 1) {
                $data['is_estancia'] = true;
                $data['estancia_text'] = "ESTANCIA #{$estancia->Secuencia}";
            }
        }
        $paciente = $atencion->paciente;
        $data['nroDoc'] = needle($paciente)->NroDocumento ?? 'S/N';
        $data['sexo'] = strtoupper($paciente->tipoSexo->Descripcion);
        $data['paciente_text'] = $paciente->full_name;
        $data['fechaNacimiento'] = dateFormat($paciente->FechaNacimiento, 'd/m/Y');
        $data['edad_text'] = $paciente->edad->Edad . ' ' . $paciente->edad->TipoEdad;
        $data['hc'] = $paciente->NroHistoriaClinica;
        $data['doc_text'] = needle($paciente->TipoDocIdentidad)->Descripcion . ' ' . needle($paciente)->NroDocumento;
        if ($estancia) {
            $data['servicio'] = strtoupper($estancia->servicio->Nombre);
            $data['fechaHoraIngreso'] = dateFormat($estancia->FechaOcupacion, 'd/m/Y') . ' ' . $estancia->HoraOcupacion;
        } else {
            $data['servicio'] = strtoupper($atencion->servicio->Nombre);
            $data['fechaHoraIngreso'] = dateFormat($atencion->FechaIngreso, 'd/m/Y') . ' ' . $atencion->HoraIngreso;
        }
        $pdf = new MPDFClass(["margin_top" => 1, "margin_bottom" => 1, 'format' => [25, 280], "orientation" => "landscape"]);
        $pdf->getMpdf()->showImageErrors = true;
        // return view('hospitalizacion::zebra.neonato', compact('data'));
        $pdf->loadView("hospitalizacion::zebra.$etapa", compact('data'));
        $save = json_encode(['NroCuenta' => $atencion->IdCuentaAtencion, 'NroHistoria' => $data['hc']]);
        Auditoria::Registrar(auth()->user()->IdEmpleado, 'Atenciones', 'imprimir-brazalete', $atencion->IdAtencion,  $save);
        return $pdf->stream();
    }

    public function test(){
        $pdf = snappy(["title" => "ORDEN HOSPIZACION"]);
        //$pdf->loadHeaderView('pdf.common.header_landscape');
        $pdf->loadView('hospitalizacion::test');
        return $pdf->stream();
    }
}
