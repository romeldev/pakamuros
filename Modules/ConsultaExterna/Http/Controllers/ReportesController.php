<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\CuentaAtencion;
use App\SIGH\Models\Common\Paciente;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ConsultaExterna\Http\Resources\AtencionFormatoResource;

class ReportesController extends Controller
{
    public function index(Atencion $atencion, $formato)
    {
        // $func = $request->service;
        try {
            return $this->$formato($atencion);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function formato($atencion)
    {
        $mpdf = mpdfclass(["margin_top" => 22]);
        $img_1 = 'img/logo/hospi.png';
        $mpdf->loadHeaderView('pdf.common.header_landscape_v2', compact('img_1'));
        $mpdf->loadView('consultaexterna::reports.atencion.formato', compact('atencion'));
        return $mpdf->stream();
    }

    // consulta historia por cuenta
    public function historiaPc(CuentaAtencion $cuenta)
    {
        return $this->formato($cuenta->atencion);
    }
}
