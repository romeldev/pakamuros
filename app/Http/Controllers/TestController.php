<?php
namespace App\Http\Controllers;

use App\Exports\ProgramacionMedica;
use App\Models\Ups;
use App\Services\ConsultaSis;
use App\Services\OpenClinic;
use App\Services\PkCenter;
use App\Services\Reniec;
use App\Services\ServicioRefon;
use App\Services\SystemUpdate;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\CondicionPaciente;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\EstadoAtencion;
use App\SIGH\Models\Maestra\Impresora;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Common\Models\Empleado;
use Modules\Common\Models\ListBarGrupo;
use Modules\Common\Models\TipoEmpleado;
use Modules\Facturacion\Models\OrdenServicio;
use Modules\Maestro\Models\TipoServicio as ModelsTipoServicio;
use Modules\OpenClinic\Models\SisTrama;
use Modules\SISPRO\Models\CatalogoManual;
use Modules\SISPRO\Models\Fua;
use Modules\SISPRO\Models\Paquete;

class TestController extends Controller
{
    public function index(Request $request)
    {
        // $openClinic = new OpenClinic();
        // $res = $openClinic->consultarObservaciones('0000421020240310012.zip');
        // dd($res);


        $data = Atencion::where('IdTipoServicio', TipoServicio::CONSULTA_EXTERNA)
            ->where(function($q) {
                $q->whereHas('SolicitudesEspecialidades', function($q){
                    $q->where('IdEstado', 1);
                })
                ->orWhereHas('AtencionInterconsultas', function($q){
                    $q->where('Estado', 1);
                })
                ->orWhereHas('Recetas', function($q){
                    $q->where('idEstado', '<>', 0);
                });
            })

            ->when($request->user_medico_id, function($value){
                $value->whereHas('MedicoIngreso', function($value){
                    $value->where('IdEmpleado', $request->user_medico_id);
                });
            })
            ->when($request->user_medico_id, function($value){
                $value->whereHas('Paciente', function($value){
                    $value->where('NroHistoriaClinica', $value);
                });
            })

            ->with([
                'Paciente',
                'MedicoIngreso.Empleado',
                'ServicioIngreso',
                'SolicitudesEspecialidades' => function ($query) {
                    $query->where('IdEstado', 1)->with(['Especialidad', 'Diagnostico']);
                },
                'AtencionInterconsultas' => function ($query) {
                    $query->where('Estado', 1)->with(['EspecialidadSolicitada', 'InterconsultaDiagnosticos.Diagnostico']);
                },
                'Recetas' => function ($query) {
                    $query->where('idEstado', '!=', 0)->with(['PuntoCarga', 'Detalles']);
                }
            ])
            ->limit(10)
            ->get()
            ;

        dd($data->toArray());


    }

    public function copiarWindows()
    {
        // Configuración de la conexión Samba
        $smbServer = "//172.16.100.69"; // Cambia esto por la dirección IP o nombre del servidor Samba
        $smbShare = "shared"; // Cambia esto por el nombre del recurso compartido en el servidor Samba
        $username = "userarfsis"; // Cambia esto por tu nombre de usuario de Samba
        $password = "123456"; // Cambia esto por tu contraseña de Samba

        // Ruta del archivo que deseas transferir
        $localFilePath = "C:/Users/romel/OneDrive/Documentos/DIAGRAMA.pdf"; // Cambia esto por la ruta local del archivo que deseas transferir
        $remoteFilePath = "{$smbServer}/{$smbShare}/tmp/DIAGRAMA.pdf"; // Cambia esto por la ruta remota donde deseas guardar el archivo en el servidor Samba

        // Montar la ruta remota como una unidad de red
        exec("net use {$smbServer} {$password} /user:{$username}");

        // Copiar el archivo al recurso compartido
        if (copy($localFilePath, $remoteFilePath)) {
            echo "Archivo transferido con éxito.";
        } else {
            echo "Error al transferir el archivo.";
        }

        exec("net use {$smbServer} /delete");
    }

    public function copiarUbuntu()
    {
        // Configuración de la conexión Samba
        $smbServer = "172.16.100.69"; // Cambia esto por la dirección IP o nombre del servidor Samba
        $smbShare = "shared"; // Cambia esto por el nombre del recurso compartido en el servidor Samba
        $username = "userarfsis"; // Cambia esto por tu nombre de usuario de Samba
        $password = "123456"; // Cambia esto por tu contraseña de Samba

        // Ruta del archivo que deseas transferir
        $localFilePath = "C:/Users/romel/OneDrive/Documentos/DIAGRAMA.pdf"; // Cambia esto por la ruta local del archivo que deseas transferir
        $remoteFilePath = "DIAGRAMA.pdf"; // Cambia esto por la ruta remota donde deseas guardar el archivo en el servidor Samba

        // Comando para copiar el archivo a través de Samba
        $command = "smbclient //$smbServer/$smbShare $password -U $username -c 'put \"$localFilePath\" \"$remoteFilePath\"'";


        // Ejecutar el comando y obtener la salida
        $output = shell_exec($command);


        // Verificar si la transferencia fue exitosa
        if ($output === null) {
            echo "Archivo transferido con éxito.";
        } else {
            echo "Error al transferir el archivo: $output";
        }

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


    public function homologarCondicionPaciente2()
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
