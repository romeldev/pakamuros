<?php
namespace App\Http\Controllers;

use App\Exports\ProgramacionMedica;
use App\Models\Ups;
use App\Services\ConsultaSis;
use App\Services\Reniec;
use App\Services\ServicioRefon;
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
use Modules\SISPRO\Models\Fua;

class TestController extends Controller
{
    public function index(Request $request)
    {
        
    }

    public function homologarCondicionPaciente()
    {
        DB::connection('sigh')->beginTransaction();
        try {
            
            $atenciones = Atencion::where('IdTipoServicio', TipoServicio::CONSULTA_EXTERNA)
                ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
                ->whereNull('IdTipoCondicionALEstab')
                ->whereNull('IdTipoCondicionALEstab')
                ->whereNotNull('FechaEgreso')
                ->orderBy('FechaIngreso', 'desc')
                ->orderBy('HoraIngreso', 'desc')
                ->get();

            // dd($atenciones->count());

            foreach($atenciones as $atencion)
            {
                $IdPaciente = $atencion->IdPaciente;
                $FechaHora = $atencion->FechaHoraIngreso;
                $IdAtencion = $atencion->IdAtencion;
                $IdServicio = $atencion->IdServicioIngreso;

                $condEstab = Paciente::calCondEstab($IdPaciente, $FechaHora, $IdAtencion);
                $condServ = Paciente::calCondServ($IdPaciente, $FechaHora, $IdAtencion, $IdServicio);
                $atencion->IdTipoCondicionALEstab = $condEstab;
                $atencion->IdTipoCondicionAlServicio = $condServ;
                $atencion->save();
            }

            
            
            DB::connection('sigh')->commit();
            dd('ok');
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            dd($e->getMessage());
        }
    }




    public function fillFuas()
    {
        //memoria ilimitada
        ini_set('memory_limit', '-1');
        DB::connection('sispro')->beginTransaction();
        try {
            $fuas = Fua::whereNull('AfiliacionCodigo')->get();
            foreach($fuas as $fua){
                $fua->AfiliacionCodigo = $fua->Atencion->DatosAdicionales->sisFiliacion->Codigo;
                $fua->AfiliacionNroIntegrante = $fua->Atencion->DatosAdicionales->sisFiliacion->AfiliacionNroIntegrante;
                $fua->AfiliacionIdPlan = $fua->Atencion->DatosAdicionales->sisFiliacion->IdPlan;
                $fua->IdDistritoDomicilio = $fua->Atencion->DatosAdicionales->sisFiliacion->IdDistritoDomicilio;
                $fua->save();
            }
            dd('migrado!');
            DB::connection('sispro')->commit();
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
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
