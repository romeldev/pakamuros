<?php
namespace App\Http\Controllers;

use App\Models\Ups;
use App\Services\ConsultaSis;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\RecetaFarm;
use App\SIGH\Models\Maestra\Impresora;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Common\Models\TipoEmpleado;
use Modules\Facturacion\Models\CatalogoServicio;
use Modules\Facturacion\Models\OrdenServicio;
use Modules\Firma\Events\FirmaErrorEvent;
use Modules\Firma\Events\FirmaSuccessEvent;
use Modules\Firma\Models\Archivo;
use Modules\Firma\Models\ArchivoDocumento;
use Modules\Firma\Models\Paquete as FirmaPaquete;
use Modules\Firma\Models\Documento as FirmaDocumento;
use Modules\SISPRO\Models\Fua;
use PhpOffice\PhpWord\Writer\HTML\Style\Generic;

class TestController extends Controller
{
    public function index(Request $request)
    {
        // event(new FirmaErrorEvent(4792, 'Error al firmar el documento'));
        event(new FirmaSuccessEvent(4792, 'Documento firmado correctamente'));
        dd('Evento emitido');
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
