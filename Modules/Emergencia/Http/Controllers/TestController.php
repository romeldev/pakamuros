<?php

namespace Modules\Emergencia\Http\Controllers;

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
        // $filtro = "and ser_Hosp='N'  and (rc01_idSexo='2' or rc01_idSexo='0') and ('00310322'>=rc01_edadMin  and '00310322'<= rc01_edadMax)";
        // $sql = "SELECT
        //     dbo.m_servicios.ser_CodSer AS dServicioCodigo,
        //     dbo.m_servicios.ser_Descripcion AS dServicio,
        //     dbo.m_servicios.ser_Hosp AS Hosp,
        //     rc.rc01_IdSexo, rc.rc01_EdadMin,
        //     rc.rc01_EdadMax
        // FROM dbo.a_detallereglasconvenio
        //     INNER JOIN dbo.a_serviciosconvenio ON dbo.a_serviciosconvenio.src_IdRCC = dbo.a_detallereglasconvenio.rcc_IdRCC
        //     INNER JOIN dbo.a_rc01 rc ON dbo.a_serviciosconvenio.src_IdRegla = rc.rc01_IdRegla
        //     INNER JOIN dbo.m_servicios ON dbo.m_servicios.ser_IdServicio = rc.rc01_IdServicio
        // WHERE
        //     (dbo.a_detallereglasconvenio.rcc_IdRCC = '001') AND (dbo.a_detallereglasconvenio.rcc_IdConvenio = '0')
        //     $filtro
        // ORDER BY dbo.m_servicios.ser_CodSer";

        // $items = DB::connection('sqlsrv_sigh_sis')->select($sql);

        // dd($items);



        $filtro = "and ser_Hosp='N'  and (rc01_idSexo='2' or rc01_idSexo='0') and ('00310322'>=rc01_edadMin  and '00310322'<= rc01_edadMax)";

        // 1: hombre, 0: mujer ->2, 2: ambos
        $sisServicios =  ProcedureSIS::SisServiciosSeleccionarPorFiltro($filtro);

        dd($sisServicios);

        $sisServicios = collect($sisServicios);

        dd($sisServicios->where('rc01_IdSexo', 0));

        $sexoAmbos = $sisServicios->where('rc01_idSexo', '2');
        dd($sexoAmbos);

        dd($sisServicios);

        $aPaterno = 'PADILLA';
        $aMaterno = 'PEÑA';
        $nombre1 = 'MILENA';
        $fNacimiento = '08-07-1991';

        $admin = ReglasSISgalenhos::SisFiliacionesDevuelveKEY($aPaterno, $aMaterno, $nombre1, $fNacimiento);

        dd($admin);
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
