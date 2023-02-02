<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Jasper;
use App\Services\SISFiliacionService;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Evolucion;
use App\SIGH\SIGHGalen\EdadDemo;
use App\SIGH\Models\Common\Autogenerado;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\CamaMovimiento;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\EpisodioDetalle;
use App\SIGH\Models\Common\EvolucionDieta;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\MedicoEspecialidad;
use App\SIGH\Models\Common\MovimientoHistoriaClinica;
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
use App\SIGH\Models\Maestra\DietaConsistencia;
use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Maestra\Sexo;
use Modules\Emergencia\Models\Interconsulta;
use App\SIGH\Models\Maestra\Impresora;
use Illuminate\Support\Facades\Http;
use Modules\Emergencia\Events\NuevaSolicitudInterconsulta;
use App\SIGH\Models\Maestra\TipoServicio;

class TestController extends Controller
{
    public function index(Request $request)
    {

        $diagnosticos = cache()->rememberForever('diagnosticos', function () {
            return Diagnostico::all();
        });


        dd($diagnosticos->count());


        $camas = Cama::with('estancias')->get();

        dd($camas->toArray());

        // servicios con camas
        $servicios = Servicio::where('IdTipoServicio', TipoServicio::CONSULTORIOS_EMERGENCIA)
        ->where('EsObservacionEmergencia', true)
        ->whereHas('camas')
        ->with(['camas.estancias'])
        ->get();


        foreach($servicios as $servicio)
        {
            dd($servicio->toArray());
        }
    }

    public function revertirAlta()
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion = Atencion::firstWhere('IdCuentaAtencion', 400060);
            $x = $atencion->revertirAlta("Prueba desde web", auth()->id());
            dd('reversion exitosa', $x);
            DB::connection('sigh')->commit();
            dd('reversion exitosa', $x);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getClientIPaddress( $request) {

        if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
            $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
            $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
        }
        $client  = @$_SERVER['HTTP_CLIENT_IP'];
        $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
        $remote  = $_SERVER['REMOTE_ADDR'];

        if(filter_var($client, FILTER_VALIDATE_IP)){
            $clientIp = $client;
        }
        elseif(filter_var($forward, FILTER_VALIDATE_IP)){
            $clientIp = $forward;
        }
        else{
            $clientIp = $remote;
        }

        return $clientIp;
     }

    public function getUserIpAddr(){
        $ipaddress = '';
        if (isset($_SERVER['HTTP_CLIENT_IP']))
            $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
        else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
            $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
        else if(isset($_SERVER['HTTP_X_FORWARDED']))
            $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
        else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
            $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
        else if(isset($_SERVER['HTTP_FORWARDED']))
            $ipaddress = $_SERVER['HTTP_FORWARDED'];
        else if(isset($_SERVER['REMOTE_ADDR']))
            $ipaddress = $_SERVER['REMOTE_ADDR'];
        else
            $ipaddress = 'UNKNOWN';
        return $ipaddress;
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
