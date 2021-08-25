<?php

namespace App\Http\Controllers\Report;

use App\Exports\CitasSolicitadasCallCenterExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade as PDF;
use App\Classes\MPDFClass;
use App\Exports\CitasSolicitadasExport;
use Maatwebsite\Excel\Facades\Excel;

class ArchivoClinicoController extends Controller
{
    public function searchReport(Request $request)
    {
        $fechaMenor = $request->fechaMenor;
        $fechaMayor = $request->fechaMayor;
        $tiempoMenor = $request->tiempoMenor;
        $tiempoMayor = $request->tiempoMayor;
        $condition = "(CAST(c.Fecha as date) BETWEEN '$fechaMenor' AND '$fechaMayor')";
        if ($tiempoMenor != 'null' & $tiempoMayor != 'null') {
            $condition = $condition . " AND (c.HoraInicio BETWEEN '$tiempoMenor' AND '$tiempoMayor')";
        }
        $historias = DB::connection('sqlsrv_sigh')->table("Citas as c")
            ->join("Pacientes as p", "p.IdPaciente", "=", "c.IdPaciente")
            ->join("Atenciones as at", "at.IdAtencion", "=", "c.IdAtencion")
            ->join("FuentesFinanciamiento as ff", "ff.IdFuenteFinanciamiento", "=", "at.idFuenteFinanciamiento")
            ->join("Servicios as s", "s.IdServicio", "=", "c.IdServicio")
            ->leftJoin("Medicos as m", "m.IdMedico", "=", "c.IdMedico")
            ->leftJoin("Empleados as e", "e.IdEmpleado", "=", "m.IdEmpleado")
            ->leftJoin("TiposEdad as te", "at.IdTipoEdad", "=", "te.IdTipoEdad")
            ->leftJoin("AtencionesDatosAdicionales as at_da", "at.IdAtencion", "=", "at_da.idAtencion")
            ->leftJoin("Establecimientos as estb", "at_da.IdEstablecimientoOrigen", "=", "estb.IdEstablecimiento")
            ->select(
                DB::raw("CONVERT(DATE,c.Fecha,105) AS Fecha"),
                "c.HoraInicio",
                "c.IdAtencion",
                "s.IdServicio",
                "p.NroHistoriaClinica",
                "p.ApellidoPaterno",
                "p.ApellidoMaterno",
                "p.PrimerNombre",
                "p.SegundoNombre",
                "p.NroDocumento",
                DB::raw("CAST(at.Edad as varchar(3)) +' '+te.Descripcion  AS Edad"),
                "p.Telefono",
                "ff.Descripcion AS FuenteFinanciamiento",
                "s.Nombre as Servicio",
                "estb.Nombre as Referencia",
                DB::raw("e.ApellidoPaterno + ' ' + e.ApellidoMaterno + ' '+ e.Nombres  AS Doctor")
            )
            ->orderByRaw("c.Fecha,s.Nombre,c.HoraInicio")
            ->whereRaw($condition)
            ->get();


        $usuarioGenera = "Generado por: " . Auth::user()->Nombres . ' ' . Auth::user()->ApellidoPaterno . ' ' . Auth::user()->ApellidoMaterno;

        if ($request->formato === 'pdf') {
            $pdf = new MPDFClass(
                [
                    'margin_top'   => 25,
                    'margin_bottom' => 20,
                    'margin_header'        => 5,
                    'margin_footer'        => 5,
                ]
            );
            $pdf->loadHeaderView('pdf.hc.header');
            $records = (collect($historias))->groupBy(['Fecha','Servicio','Doctor']);
            $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
            $pdf->loadView('pdf.hc.citasSolicitadas', compact('records'));
            return $pdf->stream(date('Y-m-d', strtotime($fechaMenor)) . " - " . date('Y-m-d', strtotime($fechaMayor)) . '.pdf');
        } else if($request->formato === 'excel') {
            return Excel::download(new CitasSolicitadasExport(collect($historias)), "CITAS-SOLICITADAS.xlsx");
        } else
        {
            $idServicios = [60,123,194,257,265,274,1293,1294,1296,1297,1298,1312,1354,1355,1311,1316,1317,1328,240,1295,1299,1300,1301,1313,196,1291,168,178,187,248,264,78,195,1356,199,132];
            $historias = $historias->whereNotIn('IdServicio',  $idServicios);
            return Excel::download(new CitasSolicitadasCallCenterExport(collect($historias)), "CITAS-SOLICITADAS-CALLCENTER.xlsx");
        }
    }
}
