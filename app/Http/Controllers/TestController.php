<?php
namespace App\Http\Controllers;

use App\Models\Facturacion\Empleado;
use App\Services\Reniec;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\SisFiliacion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Models\Consultorio;
use Modules\Common\Models\ServicioV;
use Modules\Laboratorio\Models\Orden;
class TestController extends Controller
{
    public function index(Request $request)
    {


        // $filiacion = SisFiliacion::selectRaw("
        //     *,
        //     CASE
        //             WHEN LEN(CodigoEstablAdscripcion) >= 5 THEN RIGHT(CodigoEstablAdscripcion, 5)
        //             ELSE RIGHT('00000' + CodigoEstablAdscripcion, 5)
        //     END AS CodigoEstab"
        // )
        // ->first();
        // dd($filiacion);

        $filiacion = SisFiliacion::with('estab')->limit(10)->get();
        dd($filiacion->toArray());

        $atencion = Atencion::find(647676);

        $filiacion = $atencion->DatosAdicionales->SisFiliacion;

        dd($filiacion->toArray(), $filiacion->establecimientoAdscrito, $filiacion->estab);
       

        // $IdPaciente = 554; // 6 atenciones
        // $IdPaciente = 757; // 7 atenciones
        // $atenciones = Atencion::with('ServicioIngreso')
        //     ->whereYear('FechaIngreso', 2024)
        //     ->orderBy('FechaIngreso', 'desc')
        //     ->where('IdPaciente', $IdPaciente)->get();
        // dd($atenciones->pluck('ServicioIngreso.Nombre', 'IdAtencion'));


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
