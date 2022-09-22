<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Procedure;
use App\SIGH\SIGHCommon\Autogenerado;
use App\SIGH\SIGHCommon\DOAtencion;
use App\SIGH\SIGHCommon\DoAtencionDatosAdicionales;
use App\SIGH\SIGHCommon\DOAtencionDiagnostico;
use App\SIGH\SIGHCommon\DOAtencionEmergencia;
use App\SIGH\SIGHCommon\DOCuentaAtencion;
use App\SIGH\SIGHCommon\DOPaciente;
use App\SIGH\SIGHCommon\DoPacienteDatosAdd;
use App\SIGH\SIGHCommon\DOHistoriaClinica;
use App\SIGH\SIGHNegocios\ReglasAdminision;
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
        $x = DOPaciente::where('HistoriaClinica');

        dd($x->HistoriaClinica);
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
