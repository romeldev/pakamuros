<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\SISFiliacionService;
use App\SIGH\SIGHGalen\EdadDemo;
use App\SIGH\Models\Common\Atencion;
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

class TestController extends Controller
{
    public function index(Request $request)
    {

        $this->generatePDF();

        dd('exit!');

        DB::connection('sigh')->beginTransaction();
        try {




            DB::connection('sigh')->commit();
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            dd($e->getMessage());
        }
    }


    private function getJasperConnection( $conn ): array
    {
        $data = config('database.connections')[$conn];

        $jdbcUrl = "jdbc:sqlserver://{$data["host"]}:{$data["port"]};databaseName={$data["database"]}";

        $arrayConn = [
            'driver' => "generic",
            'username' => $data["username"],
            'password' => $data["password"],
            'host' => $data["host"],
            'database' => $data["database"],
            'port' => $data["port"],
            'jdbc_driver' => 'com.microsoft.sqlserver.jdbc.SQLServerDriver',
            'jdbc_url' => $jdbcUrl,
            // 'jdbc_dir' => "C:/laragon/www/sgh/resources/jasper/jdbc",
        ];


        return $arrayConn;
    }

    public function generatePDF() {


        $jasper = new PHPJasper;

        try
        {
            // $input = "C:\Users\ADMINISTRADOR\Documents\ReportesJasper\HistoriaClinicaEmergencia.jrxml";
            // // $input = base_path('/vendor/geekcom/phpjasper/examples/hello_world.jrxml');
            // // $output = base_path();
            // $jasper = new PHPJasper();
            // $jasper->compile($input)->execute();
            // dd('jasper generado!');


            $params = [
                'ATENCION' => Atencion::first()->toJson()
                // 'AUTHOR' => 'Romel Diaz Ramos',
            ];

            dd($params);


            $input = base_path("/resources/jasper/emergencia/HistoriaClinicaEmergencia.jasper");

            $output = base_path("/resources/jasper/emergencia/HistoriaClinicaEmergencia");

            $options = [
                'format' => ['pdf'],
                'locale' => 'en',
                'params' => $params,
                'db_connection' => $this->getJasperConnection('sigh'),
            ];


            $x = $jasper->process(
                $input,
                $output,
                $options
            )
            ->execute();
            // ->output();


            dd($x);





            // $nombrePlantilla    = "hospitalizacion_cuentasincodigoprestacion";
            // $parametros         = $this->getCabeceraParams();
            // $archivoGenerado    = $jasperObject->generatePdfWithDB($nombrePlantilla, $parametros);
            // $prettyNameFile     =  "cuentas_sin_cod_prestacion ".date("d.m.Y H_i_s").".pdf";
            // return response()->file($archivoGenerado, ['Content-Disposition' => 'inline; filename="'.$prettyNameFile.'"'])->deleteFileAfterSend(true);
        }
        catch (\Exception $e)
        {
            throw new \Exception("Ha ocurrido un error: ".$jasper->output());
        }
    }

    public function getPaquetesFarmacia()
    {
        $paquetesFarm = CatalogoPaquete::farmacia()
            ->with([
                'items.farmPrecios',
                'items.farmSaldos',
            ])
            ->first();
        // dd($paquetesFarm->toArray());

        $paquetesServ = CatalogoPaquete::servicios()
            ->with([
                'items.servPrecios',
            ])
            ->get();

        dd($paquetesServ->toArray());






        dd($paquetesFarm->toArray());


        $medicamentos = CatalogoBienInsumoHosp::with([
            'items.farmPrecios',
            'items.farmSaldos',
        ])->get();

        dd($medicamentos->toArray());

        // dd($paquetes->toArray());
    }

    public function consultarMedicamentosAdministrados()
    {
        $IdCuenta = 362050;
        $FechaVisita = now();

        $detalles = RecetaDetalleView::with(['receta.medico.empleado'])
        ->whereNotNull('CantidadDespachada')
        ->whereHas('receta', function($query) use($IdCuenta, $FechaVisita) {
            return $query->where('IdPuntoCarga', 5)
                ->whereDate('FechaReceta', '<', $FechaVisita)
                ->where('IdEstado', Receta::ESTADO_DESPACHO)
                ->where(function($query) use($IdCuenta) {
                    return $query->where('idCuentaAtencion', $IdCuenta)
                        ->whereNotNull('idDosisRecetada');
                })
                ;
        })
        ->get();
        dd($detalles->toArray());
    }

    public function generateCamasPorObservacion()
    {
        $servicios = Servicio::where([
            'IdTipoServicio' => 2,
            'EsObservacionEmergencia' => true,
        ])->get();

        // dd($servicios->pluck('Nombre')->toArray());

        $codes = range('A', 'Z');

        $dataCamas = [];
        foreach($servicios as $key => $servicio)
        {
            $numCamas = rand(3, 5);
            $code = $codes[$key];
            for ($i=1; $i <= $numCamas; $i++) {
                $num = substr('000'.$i, -3);
                $cama = Cama::create([
                    'Codigo' => $code.$num,
                    'IdServicioPropietario' => $servicio->IdServicio,
                    'IdServicioUbicacionActual' => $servicio->IdServicio,
                    'IdTiposCama' => 1,
                    'IdEstadoCama' => 1
                ]);

                $cama->movimientos()->save(new CamaMovimiento([
                    'idServicio' => $servicio->IdServicio,
                    'FechaIngreso' => now(),
                ]));
            }

        }
    }
    public function generateMedicosEpecialidad()
    {
        MedicoEspecialidad::query()->delete();

        $medicos = Medico::all();
        $especialidades = Especialidad::all();

        $especialidadMedicos = [];
        foreach($especialidades as $especialidad)
        {
            $numMedicos = $medicos->random(rand(1, 5));

            foreach($numMedicos as $medico) {
                $especialidadMedicos[] = [
                    'IdEspecialidad' => $especialidad->IdEspecialidad,
                    'IdMedico' => $medico->IdMedico,
                ];
            }
        }

        MedicoEspecialidad::insert($especialidadMedicos);
    }

    public function consultaSIS(Request $request)
    {
        $params = [
            'TipoDocumento' => 1,
            'NroDocumento' => '72918104',
            'Disa' => null,
            'TipoFormato' => null,
            'NroContrato' => null,
            'Correlativo' => null,
        ];

        $data = SISFiliacionService::consulta(1, $params);


        $IdError = $data['IdError']?? null;


        if($IdError==0){
            SisFiliacion::registraActualiza($data);
        }
    }
}
