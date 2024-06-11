<?php

namespace Modules\Enfermeria\Http\Controllers;

use App;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Exports\CommonExport;
use Modules\SISPRO\Models\Fua;
use Illuminate\Routing\Controller;
use Modules\Common\Models\Consentimiento;

use Modules\SISPRO\Models\CatalogoManual;
use Modules\Caja\Models\CajaEstadoComprobante;
use Modules\Caja\Models\ComprobantePagoDetalle;
use Modules\Common\Http\Resources\ConsentimientoResource;
use Modules\Caja\Http\Resources\ComprobanteDetalleResource;
use Modules\Enfermeria\Models\NotaEnfermeria;

class NotaReporteController extends Controller
{


            public function pdf($id)
            {
                // $nota = NotaEnfermeria::with(['paciente'])->find($id);

                // $data = [
                //     'nota' => $nota
                // ];     
                $iddatos = $id;   

                ini_set('pcre.backtrack_limit', 10000000);
                $mpdf = mpdfclass(['margin_top'=> 20]);
                $mpdf->loadHeaderView('pdf.common.header_landscape');
        //     $mpdf->loadView('caja::pdf.comprobante_detalle', compact('data'));
                $mpdf->loadView('enfermeria::reports.solicitudInsumo.nota', compact('iddatos'));
                return $mpdf->stream();
            }

}

