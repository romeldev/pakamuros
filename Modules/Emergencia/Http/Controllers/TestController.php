<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Events\GenericEvent;
use App\Models\TipoFinanciamiento;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\DiagnosticoHis;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Evolucion;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\RecetaDetalleFarm;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\SIGH\Models\ConsultaExterna\ProgramacionMedica;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Facturacion\CatalogoServicioHosp;
use App\SIGH\Models\Facturacion\OrdenServicio;
use App\SIGH\Models\Facturacion\OrdenServicioPago;
use App\SIGH\Models\Facturacion\ServicioDespacho;
use App\SIGH\Models\Facturacion\ServicioFinanciamiento;
use App\SIGH\Models\Facturacion\ServicioPago;
use App\SIGH\Models\Laboratorio\ResultadoItem;
use App\SIGH\Models\Maestra\EstadoCuenta;
use App\SIGH\Models\Maestra\RecetaFrecuencia;
use App\SIGH\Models\Maestra\TipoServicio;
use App\SIGH\Models\SIS\SISFuaAtencion;
use Illuminate\Support\Facades\Hash;
use Modules\Caja\Models\EstadoFacturacion;
use Modules\Emergencia\Events\NuevoTriaje;
use Modules\Emergencia\Http\Resources\EstanciaEvolucionResource;
use Modules\Emergencia\Models\Triaje;
use Modules\Enfermeria\Models\SignoVital;

use Goutte\Client;

use Symfony\Component\HttpClient\HttpClient;

class TestController extends Controller
{
    public function index(Request $request)
    {
        $client = new Client(HttpClient::create(['verify_peer' => false]));
        $crawler = $client->request('GET', 'https://enfermeriaactual.com/listado-de-diagnosticos-nanda/');


        $x = $crawler->filter('.et_pb_section.et_pb_section_2 > .et_pb_row.et_pb_gutters2 > .et_pb_column.et_pb_column_3_4');

        $rows = $x->children('.et_pb_equal_columns');


        $list = collect([]);

        $rows->each(function ($node, $key) use($list) {
            if($key!=0){
                $cols = $node->children();
                $cols->each(function ($node) use($list) {
                    $cards = $node->children('.et_pb_module');

                    $cards->each(function($node, $key) use($list) {
                        $titleParts = explode('(', $node->filter('h5')->text());

                        $body = $node->filter('.et_pb_toggle_content')->first();
                        $ps = $body->children('p');
                        $uls = $body->children('ul');
                        $descripcion = $ps->eq(0)->text();


                        $dx = (object)[];

                        $dx->title = trim($titleParts[0]);
                        $dx->codigo = trim(str_replace(')', '', $titleParts[1]) );
                        $dx->descripcion = $descripcion;


                        if($dx->codigo=='00146'){
                            dd($ps->count(), $ps->text());
                        }

                        if($ps->count()==3){

                            $factorTitle = (String) $ps->eq(1)->text();
                            $caracteristicaTitle = (String) $ps->eq(2)->text();

                            // if($key==1){
                            //     dd($key==1, $factorTitle=='Factores relacionados:', $factorTitle, $caracteristicaTitle);
                            // }

                            if( strtolower($factorTitle)=='factores relacionados:'){
                                $uls->eq(0)->children()->each(function($node) use($dx) {
                                    $dx->factores[] = $node->text();
                                });
                            }

                            if( strtolower($caracteristicaTitle)=='características:'){
                                $uls->eq(1)->children()->each(function($node) use($dx) {
                                    $dx->caracteristicas[] = $node->text();
                                });
                            }
                            // if($key==1){
                            //     dd($dx);
                            // }
                        }else {
                            // dd($ps->count(), $ps->text(), $titleParts);
                        }

                        $list->push($dx);
                    });
                });
            }
        });

        dd($list);
    }

    public function examenesImagens()
    {

        $this->crearOrdenServicio(
            $atencion->IdCuenta,
            $servicio->IdProducto,
            $atencion->IdServicioIngreso
        );
               // $itemsCpt = ItemCpt::with([
        //     'ItemGrupo',
        //     'Item',
        //     'Grupo',
        //     'ProductoCpt',
        // ])->where('idProductoCpt', 3278)->get();
        // dd($itemsCpt->toArray());

        // $resultados = ResultadoItem::with([
        //     'ItemCpt',
        // ])->where([
        //     'idOrden' => 78353,
        //     'idProductoCpt' => 3278,
        // ])->get();
        // dd($resultados->toArray());
    }

    public function crearOrdenServicio($IdCuenta, $IdProducto, $IdServicioPaciente)
    {
        $atencion = Atencion::firstWhere('IdCuentaAtencion', $IdCuenta);

        $tipoFinanciamiento = TipoFinanciamiento::find($atencion->IdTipoFinanciamiento);

        $servicio = CatalogoServicio::find($IdProducto);

        $servicioHos = CatalogoServicioHosp::where([
            'IdProducto' => $IdProducto,
            // 'IdTipoFinanciamiento' => $atencion->IdTipoFinanciamiento,
        ])->first();

        if( $servicioHos->PrecioUnitario == 0 && $servicioHos->SeUsaSinPrecio == false){
            $codigoNombre = $servicio->Codigo . " " . $servicio->Nombre;
            $errorMessage = "Tiene problemas con el ID SERVICIO: ".$codigoNombre." para el PRODUCTO/PLAN: ".$this->IdTipoFinanciamiento." ...consulte al ADMINISTRADOR DEL SISTEMA....";
            throw new \Exception($errorMessage);
        }

        $precioUnitario = $servicioHos->PrecioUnitario;

        $ordenServicio = OrdenServicio::create([
            'IdCuentaAtencion' => $atencion->IdCuenta,
            'IdPuntoCarga' => 10,
            'FechaCreacion' => now(),

            'IdServicioPaciente' => $IdServicioPaciente,
            'IdEstadoFacturacion' => 1, //Atendido
            'IdPaciente' => $atencion->IdPaciente,
            'idTipoFinanciamiento' => $atencion->IdTipoFinanciamiento,
            'idFuenteFinanciamiento' => $atencion->idFuenteFinanciamiento,
            'IdUsuario' => auth()->id(),
            'FechaDespacho' => now(),
            'IdUsuarioDespacho' => auth()->id(),
            'FechaHoraRealizaCpt' => now(),
        ]);
        // dd('ordenServicio', $ordenServicio->toArray());

        $servicioDespacho = ServicioDespacho::create([
            'idOrden' => $ordenServicio->IdOrden,
            'IdProducto' => $servicio->IdProducto,
            'Cantidad' => 1,
            'Precio' => $precioUnitario,
            'Total' => $precioUnitario,
            'idReceta' => 0,
            'labConfHIS' => '',
            'GrupoHIS' => 0,
            'SubGrupoHIS' => 0,
        ]);
        // dd('servicioDespacho', $servicioDespacho->toArray());

        // dd([
        //     'atencion' => $atencion->toArray(),
        //     'tipoFinanciamiento' => $tipoFinanciamiento->toArray(),
        //     'servicio' => $servicio->toArray(),
        //     'servicioHos' => $servicioHos->toArray(),
        //     'precioUnitario' => $precioUnitario,
        // ]);


        if($tipoFinanciamiento->GeneraPago!=1){

            $ordenServicioPago = OrdenServicioPago::create([
                'idOrden' => $ordenServicio->IdOrden,
                'FechaCreacion' => now(),
                'IdEstadoFacturacion' => 1,   //'Registrado
                'IdUsuario' => auth()->id(),
                'ImporteExonerado' => 0,
            ]);
            // dd('ordenServicioPago', $ordenServicioPago->toArray());

            // '***********Contado ***********
            $servicioPago = ServicioPago::create([
                'idOrdenPago' => $ordenServicioPago->idOrdenPago,
                'idProducto' => $servicio->IdProducto,
                'Cantidad' => 1,
                'Precio' => $precioUnitario,
                'Total' => $precioUnitario,
            ]);

            // dd('servicioPago', $servicioPago->toArray());

        }else {
            $servicioFinanciamiento = ServicioFinanciamiento::create([
                'idOrden' => $ordenServicio->IdOrden,
                'idProducto' => $servicio->IdProducto,
                'idFuenteFinanciamiento' => $atencion->idFuenteFinanciamiento,
                'IdTipoFinanciamiento' => $atencion->IdTipoFinanciamiento,
                'CantidadFinanciada' => 1,
                'FechaAutoriza' => now(),
                'IdUsuarioAutoriza' => auth()->id(),
                'PrecioFinanciado' => $precioUnitario,
                'TotalFinanciado' => $precioUnitario,
                'idEstadoFacturacion' => 1,
            ]);
            // dd('servicioFinanciamiento', $servicioFinanciamiento->toArray());
        }

        dd($servicio->toArray());

        $servicioHos = CatalogoServicioHosp::first();


        dd('crear orden servicio');
    }


    public function programacionCE(Request $request)
    {

        $programacion = ProgramacionMedica::with([
            'Medico.Empleado',
            'Especialidad',
        ])->whereDate('Fecha', '2023-02-02')->get();

        $medicos = $programacion->unique('Medico.IdMedico')->pluck('Medico')->sortBy('IdMedico')->values();

        $especialidades = $programacion->unique('Especialidad.IdEspecialidad')->pluck('Especialidad')->sortBy('IdEspecialidad')->values();

        foreach($especialidades as $especialidad){

            $medicos = $programacion->where('IdEspecialidad', $especialidad->IdEspecialidad);

            dd($medicos);

            $especialidad->medicos = $medicos;

            $especialidad->programaciones = $programacion->where('IdEspecialidad', $especialidad->IdEspecialidad);
        }


        return view('enfermeria::test', compact('especialidades'));
    }

    public function devFua(Request $request)
    {
        $fuaAtencion = SISFuaAtencion::with([
            'atencion',
            'fuaAtencionDIA',
            'fuaAtencionINS',
            'fuaAtencionMED',
            'FuaAtencionPRO',
            'fuaAtencionSMI',
        ])
        ->find('410388') // de emergencia cono todos datos fua
        // ->find('366029')
        ;

        dd($fuaAtencion->toArray());
    }

    public function buscarCuentasEmergSinAltaYVariasEstancias()
    {
        $atenciones = Atencion::where('IdTipoServicio', TipoServicio::CONSULTORIOS_EMERGENCIA)
        ->whereHas('Cuenta', function($q){
            $q->where('IdEstado', EstadoCuenta::ABIERTO);
        })
        ->with('Estancias')
        ->get()
        ->filter(function($atencion){
            return $atencion->Estancias->count() > 1;
        });

        dd($atenciones->toArray());
    }

    public function corregirDiagnosticosSegunHis()
    {
        dd('be careful');
        $diagnosticoHis = DiagnosticoHis::limit(14000)->get();

        $match = 0;

        foreach($diagnosticoHis as $diagnosticoHis)
        {
            $diagnostico = Diagnostico::where('CodigoCIE10', $diagnosticoHis->Codigo)->first();
            if($diagnostico){
                $match++;

                $datosOriginales = $diagnostico->CorreccionHis['original']?? [
                    'EdadMinDias' => $diagnostico->EdadMinDias,
                    'EdadMaxDias' => $diagnostico->EdadMaxDias,
                    'IdTipoSexo' => $diagnostico->IdTipoSexo,
                ];

                $correcion = [
                    'original' => $datosOriginales,
                    'his' => [
                        'EdadMinDias' => $diagnosticoHis->EdadMinDias,
                        'EdadMaxDias' => $diagnosticoHis->EdadMaxDias,
                        'IdTipoSexo' => $diagnosticoHis->IdTipoSexo,
                    ]
                ];

                $diagnostico->EdadMinDias = $diagnosticoHis->EdadMinDias;
                $diagnostico->EdadMaxDias = $diagnosticoHis->EdadMaxDias;
                $diagnostico->IdTipoSexo = $diagnosticoHis->IdTipoSexo;
                $diagnostico->CorreccionHis = $correcion;
                $diagnostico->save();
                // dd('diagnosticosCorregidos', $diagnostico->toArray());
            }
        }

        //12:29

        dd([
            'match' => $match
        ]);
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
}
