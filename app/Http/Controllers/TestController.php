<?php
namespace App\Http\Controllers;

use App\Models\Ups;
use App\Services\ConsultaSis;
use App\Services\Reniec;
use App\Services\ServicioRefon;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\Impresora;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

use Modules\Refcon\Models\Colegio;
use Modules\Refcon\Models\CondicionPaciente;
use Modules\Refcon\Models\Especialidad;
use Modules\Refcon\Models\MotivoReferencia;
use Modules\Refcon\Models\Profesion;
use Modules\Refcon\Models\TipoDocumento;
use Modules\Refcon\Models\TipoTransporte;

class TestController extends Controller
{
    public function index(Request $request)
    {
        // $servicioRefcon = new ServicioRefon();

        // Catálogo para Contrarreferencia - Interoperabilidad
        // $result = $servicioRefcon->fetchInterop('get', 'contrarreferencia-interoperabilidad/v1.0/listadoCalificacion');
        // $result = $servicioRefcon->fetchInterop('get', 'contrarreferencia-interoperabilidad/v1.0/listadoCondicionPaciente');

        // Catálogo para Referencia - Interoperabilidad
        // $result = $servicioRefcon->fetchInterop('get', 'referencia-interoperabilidad/v1.0/listadoCondicionPaciente');
        // $result = $servicioRefcon->fetchInterop('get', 'referencia-interoperabilidad/v1.0/listadoMotivoReferencia');

        // Catálogo para Referencia y Contrareferencia - Interoperabilidad
        // $result = $servicioRefcon->fetchInterop('get', 'refcon-interoperabilidad/v1.0/listadoCiex', ['idCiex'=> 'A000']);
        // $result = $servicioRefcon->fetchInterop('get', 'refcon-interoperabilidad/v1.0/listadoColegio', ['idProfesion'=> '23']);

        // $result = $servicioRefcon->fetchInterop('get', 'refcon-interoperabilidad/v1.0/listadoEspecialidades');
        // $result = $servicioRefcon->fetchInterop('get', 'refcon-interoperabilidad/v1.0/listadoProfesiones');
        // $result = $servicioRefcon->fetchInterop('get', 'refcon-interoperabilidad/v1.0/listadoTipoDocumento');
        // $result = $servicioRefcon->fetchInterop('get', 'refcon-interoperabilidad/v1.0/listadoTipoTransporte');
        // $result = $servicioRefcon->fetchInterop('get', 'refcon-interoperabilidad/v1.0/listadoUbigeoDepartamento');
        // $result = $servicioRefcon->fetchInterop('get', 'refcon-interoperabilidad/v1.0/listadoUbigeoProvincia', ['idDepartamento' => '06']);
        // $result = $servicioRefcon->fetchInterop('get', 'refcon-interoperabilidad/v1.0/listadoUbigeoDistrito', ['idDepartamento' => '06', 'idProvincia' => '05']);


        // $result = $servicioRefcon->fetchIntegra('get', 'refcon/integracion/v1.0/referencia/listadoEspecialidades');
        // $result = $servicioRefcon->fetchIntegra('get', 'refcon/integracion/v1.0/referencia/listadoUps/04210');
        // $result = $servicioRefcon->fetchIntegra('get', 'refcon/integracion/v1.0/referencia/estadoReferencia', ['idReferencia' => '1364226']);

        // $result = $servicioRefcon->fetchIntegra('post', 'refcon/integracion/v1.0/referencia/consultaReferenciaPaciente', [
        //     'establecimientoDestino' => "06214",
        //     'numerodocumento' => "77037878",
        //     'tipodocumento' => "1"
        // ]);

        // $result = $servicioRefcon->fetchIntegra('post', 'refcon/integracion/v1.0/referencia/consultaReferencia', [
        //     'establecimientoDestino' => "06214",
        //     'numerodocumento' => "77037878",
        //     'tipodocumento' => "1"
        // ]);

        // dd($result);

        // $this->migraCatalogoRef();
    }

    public function migraCatalogoRef()
    {
        TipoDocumento::sync();
        Especialidad::sync();
        MotivoReferencia::sync();
        CondicionPaciente::sync();
        TipoTransporte::sync();
        Profesion::sync();
        Colegio::sync();
        dd('sync!');
    }

    public function migrarUps()
    {
        $path = "C:\\Users\\romel\\Downloads\\UPS - Unidad Productora de Servicios-SETIIPRESS_04_08_2021.xlsx";
        $data = Excel::toCollection(null, $path)[0]->toArray();
        unset($data[0]);
        $data = array_values($data);


        foreach ($data as $key => $value) {

            // Limipar texto original
            $descripcion = trim($value[1]);
            if (substr($descripcion, -1) == '-') {
                $descripcion = trim(substr($descripcion, 0, -1));
            }
            $descripcion = preg_replace('/\s+/', ' ', $descripcion);

            $descripcionParts = explode('-', $descripcion);

            $codigo = $value[0];

            // dd($descripcionParts);

            $nivel = count($descripcionParts);

            if($nivel == 1){
                $padre = null;
                $nombre = trim($descripcionParts[0]);
            }

            if($nivel == 2){
                $padre = substr($codigo, 0, 2).'0000';
                $nombre = trim($descripcionParts[1]);
            }

            if($nivel == 3){
                $padre = substr($codigo, 0, 4).'00';
                $nombre = trim($descripcionParts[2]);
            }

            if($nivel == 4){
                $padre = substr($codigo, 0, 5).'0';
                $nombre = trim($descripcionParts[3]);
            }


            Ups::updateOrCreate(
                [ 'Codigo' => $codigo ],
                [
                    'Descripcion' => $descripcion,
                    'Nombre' => $nombre,
                    'Nivel' => count($descripcionParts),
                    'Padre' => $padre,
                ]
            );
        }
    }


    public function homologarCondicionPaciente()
    {
        // memory limit 1g
        ini_set('memory_limit', '-1');

        $atenciones = Atencion::whereNotNull('FechaEgreso')->get();

        foreach ($atenciones as $key => $atencion) {
            $IdPaciente = $atencion->IdPaciente;
            $FechaHora = $atencion->FechaIngreso->format('Y-m-d').' '.$atencion->HoraIngreso;
            $IdAtencion = $atencion->IdAtencion;
            $IdServicio = $atencion->IdServicioIngreso;

            $condEstab = Paciente::calCondEstab($IdPaciente, $FechaHora, $IdAtencion);
            $condServ = Paciente::calCondServ($IdPaciente, $FechaHora, $IdAtencion, $IdServicio);
            $atencion->CondEstab = $condEstab;
            $atencion->CondServ = $condServ;
            $atencion->save();
        }
        dd('Atenciones homologadas', $data->count());

       
    }
}
