<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Jasper;
use App\Services\SISFiliacionService;
use App\SIGH\SIGHGalen\EdadDemo;
use App\SIGH\Models\Common\Atencion;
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
use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Maestra\Sexo;

class TestController extends Controller
{
    public function index(Request $request)
    {

        return $this->reporteRecetaMedicamentos($request);

        DB::connection('sigh')->beginTransaction();
        try {

            DB::connection('sigh')->commit();
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            dd($e->getMessage());
        }
    }

    public function reporteRecetaMedicamentos($request)
    {
        $jasper = new Jasper();
        try
        {
            $params = [
                'ID_RECETA' => '2846',
            ];

            $input = base_path("resources/jasper/emergencia/receta_medicamentos.jasper");

            $options = [
                'format' => ['pdf'],
                'locale' => 'en',
                'params' => $params,
                'db_connection' => Jasper::conn('sigh'),
            ];

            $file = $jasper->generate($input, $options);
            $prettyNameFile =  "RecetaMedicamentos_".date("d.m.Y_H:i:s").".pdf";
            return response()->file($file, ['Content-Disposition' => 'inline; filename="'.$prettyNameFile.'"'])->deleteFileAfterSend(true);
        }
        catch (\Exception $e){
            // throw new \Exception("Ha ocurrido un error: ".$e->getMessage());
            throw new \Exception("Ha ocurrido un error: ".$jasper->output());
        }
    }



}
