<?php
namespace App\Http\Controllers;

use App\Models\Ups;
use App\Services\ConsultaSis;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Maatwebsite\Excel\Facades\Excel;
class TestController extends Controller
{
    public function index(Request $request)
    {

        $ups = Ups::whereCodigo('250301')->first();

        dd($ups->toArray(), $ups->parent->toArray());

        $ups = Ups::whereNull('Padre')
            ->where('Codigo', '250000')
            ->with('children')->get();

        dd($ups->toArray());




        dd($ups->toArray());

        $fuaResponsable = FuaResponsable::find(70);



        $consultaSis = new ConsultaSis();
        dd($consultaSis->consultaDocumento(1, '72918104'));
        // dd($consultaSis->consultaContrato(160, '2', '72918104', null));
        // dd($consultaSis->consultaContrato(160, 'E', '10468932', null));





        // $condEstab = Paciente::calCondEstab('13394', null, null); // => R
        // $condEstab = Paciente::calCondEstab('13394', null, '651436'); // => C
        // $condEstab = Paciente::calCondEstab('13394', '2023-12-04 08:00', '624855'); // => N

        // $condServ = Paciente::calCondServ('21899', '2023-01-28 08:27', '427161', '1359');   // => C
        // $condServ = Paciente::calCondServ('21899', '2023-01-28 08:27', '415022', '1359');   // => R
        // $condServ = Paciente::calCondServ('21899', '2023-01-13 08:01', '407955', '118');   // => N
        // dd($condServ);

        // $this->homologarCondicionPaciente();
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

        dd('ok');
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
