<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Jasper;
use App\Services\SISFiliacionService;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\SIGHGalen\EdadDemo;
use App\SIGH\Models\Common\Autogenerado;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\CamaMovimiento;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\EpisodioDetalle;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\MedicoEspecialidad;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Common\RecetaDetalleView;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Common\SisFiliacion;
use App\SIGH\Models\Common\VisitaMedica;
use App\SIGH\Models\Enfermeria\TratramientoDosis;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoPaquete;
use App\SIGH\Models\Facturacion\CatalogoPaqueteDetalleV;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Facturacion\OrdenServicioPago;
use App\SIGH\Models\Facturacion\PuntoCarga;
use App\SIGH\Models\Facturacion\ServicioFinanciamiento;
use App\SIGH\Models\Facturacion\ServicioPago;
use App\SIGH\Models\Farmacia\Almacen;
use App\SIGH\Models\Farmacia\Saldo;
use App\SIGH\Models\Maestra\Cargo;
use App\SIGH\Models\Maestra\Especialidad;
use App\SIGH\Negocios\AltaAdmin;
use App\SIGH\SIGHSis\ReglasFacturacion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\BancoSangre\Models\Catalogo;
use Modules\Emergencia\Models\Triaje;
use Modules\Emergencia\Models\TriajeVariable;
use PHPJasper\PHPJasper;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\RecetaFarm;
use App\SIGH\Models\Common\RecetaM;
use App\SIGH\Models\Common\RecetaP;
use App\SIGH\Models\ConsultaExterna\AtencionCe;
use App\SIGH\Models\Facturacion\CatalogoServicioHosp;
use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Maestra\Sexo;
use Modules\Emergencia\Models\Interconsulta;
use App\SIGH\Models\Maestra\Impresora;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\Printer;

class TestController extends Controller
{
    public function index(Request $request)
    {
        // $connector = new WindowsPrintConnector("smb://Hgj0363/epsondev");
        // $connector = new WindowsPrintConnector("smb://HGJ0363/Star SP700 Cutter (SP742)");
        $connector = new WindowsPrintConnector("smb://Hgj0363/Star SP700 Cutter (SP742)");
        // $connector = new FilePrintConnector("Star SP700 Cutter (SP742)");

        dd($connector);



        // $connector = Impresora::connector('emergencia.triaje');
        // $printer = Printer::name('emergencia.triaje');
        $printer = new Printer($connector);
        $printer->text("Hello World!\n");
        $printer->cut();
        $printer->close();
    }

    public function reporteRecetaMedicamentos($request)
    {
        $subReportDir =  base_path("resources\\jasper\\receta\\");
        $subReportDir = str_replace("\\", "/", $subReportDir);

        $jasper = new Jasper();
        try
        {
            $params = [
                'SUBREPORT_DIR' => $subReportDir,
                // 'SUBREPORT_DIR' => "C:/laragon/www/sgh/resources/jasper/receta/",
                'ID_RECETA' => $request->IdReceta,
                // 'ID_RECETA' => '972',
            ];

            $input = base_path("resources\\jasper\\receta\\receta.jasper");
            // $input = base_path("resources\\jasper\\receta\\receta.jrxml");

            $options = [
                'format' => ['pdf'],
                'locale' => 'en',
                'params' => $params,
                'db_connection' => Jasper::conn('sigh'),
            ];

            $file = $jasper->generate($input, $options);

            $prettyName =  "RecetaMedicamentos_".date("d.m.Y_H:i:s").".pdf";

            return $jasper->response($file, $prettyName);
        }
        catch (\Exception $e){
            // throw new \Exception("Ha ocurrido un error: ".$e->getMessage());
            throw new \Exception("Ha ocurrido un error: ".$jasper->output());
        }
    }
}
