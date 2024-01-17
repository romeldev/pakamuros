<?php
namespace App\Http\Controllers;

use App\Services\ConsultaSis;
use App\Services\Reniec;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\RecetaServ;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
class TestController extends Controller
{
    public function index(Request $request)
    {

        $consultaRenic = Reniec::consulta($request->dni);

        // dd($consultaRenic);

        dd([
            'nombres' => $consultaRenic['data']['nombres'],
            'sexo' => $consultaRenic['data']['sexo'],
            'estado_civil' => $consultaRenic['data']['estado_civil'],
        ]);

        $recetaServ = RecetaServ::find(110117);

        dd($recetaServ->diagnosticos->toArray());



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
