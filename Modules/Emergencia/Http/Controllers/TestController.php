<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Models\SisFiliacion;
use App\Services\Procedure;
use App\Services\ProcedureSIS;
use App\SIGH\SIGHCommon\Autogenerado;
use App\SIGH\SIGHCommon\Departamento;
use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHCommon\AtencionDatosAdicionales;
use App\SIGH\SIGHCommon\AtencionDiagnostico;
use App\SIGH\SIGHCommon\AtencionEmergencia;
use App\SIGH\SIGHCommon\CuentaAtencion;
use App\SIGH\SIGHCommon\Paciente;
use App\SIGH\SIGHCommon\PacienteDatosAdd;
use App\SIGH\SIGHCommon\HistoriaClinica;
use App\SIGH\SIGHCommon\Medico;
use App\SIGH\SIGHCommon\Servicio;
use App\SIGH\SIGHCommon\Ubigeo;
use App\SIGH\SIGHGalen\AdmisionEmergenciaAgregar;
use App\SIGH\SIGHNegocios\ReglasAdminision;
use App\SIGH\SIGHSis\ReglasSISgalenhos;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use sghTipoEstados;
use sghTipoServicio;

class TestController extends Controller
{

    public function index(Request $request)
    {


        $data = Procedure::DevuelveServiciosDelHospitalFiltro('(2,4) ORDER BY dbo.TiposServicio.Descripcion,dbo.Servicios.Nombre');

        dd($data);
        $servicios = Servicio::with('tipoServicio')->whereIn('IdTipoServicio', [2, 4])
        ->join('TiposServicio', 'TiposServicio.IdTipoServicio', 'Servicios.IdTipoServicio')
        ->orderBy('Nombre')
        // ->orderBy('TiposServicio.Descripcion')
        ->select('Servicios.IdServicio')
        ->get();

        $servicios = $servicios->map(function($servicio){
            $descrip = implode(" - ", [
                $servicio->Nombre,
                $servicio->especialidad->Nombre,
                $servicio->tipoServicio->Descripcion
            ]);
            return [
                'IdServicio' => $servicio->IdServicio,
                'DservicioHosp' => $descrip,
            ];
        });

        dd($servicios->toArray());
    }


    public function AuditoriaAgregarV($lnIdUsuario, $lcAccionAME, $lnIdRegistroDeTabla, $lcTablaSql, $wxConexion=null, $lnIdListItem="", $lcNombrePc, $lcObservaciones)
    {
        // insert into Auditoria (
        //     IdEmpleado,Accion,IdRegistro,Tabla,FechaHora,idListItem,nombrePC,observaciones) values (
        //     @IdEmpleado,@Accion,@IdRegistro,@Tabla,getdate(),@idListItem,@nombrePC,@observaciones)

        // DB::connection('sqlsrv_sigh');
        DB::connection('sqlsrv_sigh')->beginTransaction();
        try {
            Procedure::AuditoriaAgregarV($lnIdUsuario, $lcAccionAME, $lnIdRegistroDeTabla, $lcTablaSql, $lnIdListItem, $lcNombrePc, $lcObservaciones);
            DB::connection('sqlsrv_sigh')->commit();
        } catch (\Exception $e) {
            DB::connection('sqlsrv_sigh')->rollBack();
            dd($e->getMessage());
        }
    }
}
