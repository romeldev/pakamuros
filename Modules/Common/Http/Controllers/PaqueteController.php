<?php

namespace Modules\Common\Http\Controllers;

// use App\SIGH\Models\Facturacion\FactCatalogoPaquete;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Exports\ExportExcel;
use App\Services\JReport;
use Modules\Common\Models\FactCatalogoPaquete;

class PaqueteController extends Controller
{
    public function index(FactCatalogoPaquete $idpaquete, $paquete)
    {
        // $func = $request->service;
        try {
            return $this->$paquete($idpaquete);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function paquete($idpaquete)
    {
    // Cargar el paquete junto con las relaciones necesarias
    $paquete = FactCatalogoPaquete::with('facturacionCatalogoPaquetes.catalogoBienInsumo', 'facturacionCatalogoPaquetes.catalogoServicio', 'usuario')
                                   ->find($idpaquete->idFactPaquete);

        $mpdf = mpdfclass(["margin_top" => 22]);
        $img_1 = 'img/logo/hospi.png';
        $mpdf->loadHeaderView('pdf.common.header_landscape_v2', compact('img_1'));
        $mpdf->loadView('common::reports.paquete', compact('paquete'));
        return $mpdf->stream();
    }

    public function listaPaquete(Request $request)
    {
        $paquetes = FactCatalogoPaquete::with('usuario','puntoCarga')
                                        ->orderBy('idFactPaquete')
                                        ->get();

            // Crear un array manualmente
        $paquetesData = $paquetes->map(function($paquete) {
            return [
                'idFactPaquete' => $paquete->idFactPaquete,
                'Codigo' => $paquete->Codigo,
                'Descripcion' => $paquete->Descripcion,
                'nombreUsuario' => $paquete->usuario ? $paquete->usuario->Nombres : 'Sin usuario',
                'nombrePuntoCarga' => $paquete->puntoCarga ? $paquete->puntoCarga->Descripcion : 'Sin punto de carga',
                'FechaCreacion' => $paquete->FechaCreacion,
            ];
        });

        $view =  view('common::reports.excel.paquetes', compact('paquetesData'));
        // return $view;

        $title = 'Paquetes '. now()->format('d-m-Y His').'.xlsx';

        return (new ExportExcel($view) )->download($title);

        $input =  base_path('Modules\Common\Resources\views\reports\jasper\Empleados.jasper');
        // $output =  base_path('Modules\Common\Resources\views\reports\jasper\Empleados');
        $params = [
            'LOGO_HOSPITAL' => public_path('img/logo/logo.png'),
        ];
        $options = [
            'format' => ['pdf'],
            'locale' => 'en',
            'params' => $params,
            'db_connection' => JReport::conn('sigh'),
        ];
        $report = new JReport();
        $report->setInput($input);
        $report->setOptions($options);
        $file = $report->make();
        return JReport::response($file.'.pdf', 'Paquetes', true);
    }

}
