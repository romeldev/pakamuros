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
        $query = DB::connection('sqlsrv_sigh')
        ->table('Atenciones')
        ->join('FuentesFinanciamiento', 'Atenciones.idFuenteFinanciamiento', 'FuentesFinanciamiento.IdFuenteFinanciamiento')
        ->join('Servicios', 'Atenciones.IdServicioEgreso', 'Servicios.IdServicio')
        ->join('Pacientes', 'Atenciones.IdPaciente', 'Pacientes.IdPaciente')
        ->join('TiposNumeracionHistoria', 'Pacientes.IdTipoNumeracion', 'TiposNumeracionHistoria.IdTipoNumeracion')
        ->select(
            'Atenciones.IdTipoServicio',
            'Atenciones.IdPaciente',
            'Atenciones.IdAtencion',
            'Atenciones.IdCuentaAtencion',
            'Pacientes.ApellidoPaterno',
            'Pacientes.ApellidoMaterno',
            'Pacientes.PrimerNombre',
            'Pacientes.SegundoNombre',
            'Pacientes.NroHistoriaClinica',
            'Pacientes.FechaNacimiento AS FecNacim',
            DB::raw('CONVERT(char(10), dbo.Atenciones.FechaIngreso, 103) AS FechaIngreso'),
            'Atenciones.HoraIngreso',
            DB::raw('CONVERT(char(10), dbo.Atenciones.FechaEgreso, 103) AS FechaEgreso'),
            'Atenciones.HoraEgreso',
            'Servicios.Nombre AS ServicioActual',
            'Atenciones.Edad AS Edad',
            'Pacientes.IdTipoNumeracion',
            'Atenciones.IdServicioIngreso',
            'TiposNumeracionHistoria.Descripcion AS TipoNumeracion',
            DB::raw('CONVERT(
                char(10),
                dbo.Atenciones.FechaEgresoAdministrativo,
                103
            ) AS FechaEgresoAdministrativo'),
            'Atenciones.HoraEgresoAdministrativo',
            'FuentesFinanciamiento.Descripcion AS Plan',
            'Atenciones.idEstadoAtencion',
            'Atenciones.idMedicoEgreso'
            );
            
        $query->where('Pacientes.IdDocIdentidad', 1)
        ->whereIn('Atenciones.IdTipoServicio', [2,4])
        ->where('Atenciones.EsPacienteExterno', '<>', 1);

        if($request->IdServicio) $query->where('Atenciones.IdServicioEgreso', $request->IdServicio);
        if($request->NroDocumento) $query->where('Pacientes.NroDocumento', $request->NroDocumento);
        if($request->Fecha) $query->whereDate('Atenciones.FechaIngreso', $request->Fecha);

        $data = $query->orderBy('Atenciones.FechaIngreso', 'desc')
            ->orderBy('Atenciones.HoraIngreso', 'desc')
            ->orderBy('Pacientes.ApellidoPaterno')
            ->orderBy('Pacientes.ApellidoMaterno')
            ->orderBy('Pacientes.PrimerNombre')
            ->paginate(10);


            
        dd($data->toArray());
        // WHERE dbo.Pacientes.idDocIdentidad=1
        //     and dbo.Pacientes.NroDocumento =''72918104''
        //     and dbo.Atenciones.IdServicioEgreso =249 
        //     and dbo.Atenciones.idTipoServicio in (2,4)
        //     and dbo.atenciones.EsPacienteExterno<>1
        // order by 
        //     Atenciones.FechaIngreso desc,
        //     Atenciones.HoraIngreso desc,
        //     Pacientes.ApellidoPaterno,
        //     Pacientes.ApellidoMaterno,
        //     Pacientes.PrimerNombre'

        // SELECT
        //     dbo.Atenciones.IdTipoServicio,
        //     dbo.Atenciones.IdPaciente,
        //     dbo.Atenciones.IdAtencion,
        //     dbo.Atenciones.IdCuentaAtencion,
        //     dbo.Pacientes.ApellidoPaterno,
        //     dbo.Pacientes.ApellidoMaterno,
        //     dbo.Pacientes.PrimerNombre,
        //     dbo.Pacientes.SegundoNombre,
        //     dbo.Pacientes.NroHistoriaClinica,
        //     dbo.Pacientes.FechaNacimiento AS FecNacim,
        //     CONVERT(char(10), dbo.Atenciones.FechaIngreso, 103) AS FechaIngreso,
        //     dbo.Atenciones.HoraIngreso,
        //     CONVERT(char(10), dbo.Atenciones.FechaEgreso, 103) AS FechaEgreso,
        //     dbo.Atenciones.HoraEgreso,
        //     dbo.Servicios.Nombre AS ServicioActual,
        //     dbo.Atenciones.Edad AS Edad,
        //     dbo.Pacientes.IdTipoNumeracion,
        //     dbo.Atenciones.IdServicioIngreso,
        //     dbo.TiposNumeracionHistoria.Descripcion AS TipoNumeracion,
        //     CONVERT(
        //         char(10),
        //         dbo.Atenciones.FechaEgresoAdministrativo,
        //         103
        //     ) AS FechaEgresoAdministrativo,
        //     dbo.Atenciones.HoraEgresoAdministrativo,
        //     dbo.FuentesFinanciamiento.Descripcion AS [Plan],
        //     dbo.Atenciones.idEstadoAtencion,
        //     dbo.atenciones.idMedicoEgreso
        // FROM
        //     dbo.Atenciones
        //     LEFT OUTER JOIN dbo.FuentesFinanciamiento ON dbo.Atenciones.idFuenteFinanciamiento = dbo.FuentesFinanciamiento.IdFuenteFinanciamiento
        //     LEFT OUTER JOIN dbo.Servicios ON dbo.Atenciones.IdServicioEgreso = dbo.Servicios.IdServicio
        //     LEFT OUTER JOIN dbo.Pacientes ON dbo.Atenciones.IdPaciente = dbo.Pacientes.IdPaciente
        //     LEFT OUTER JOIN dbo.TiposNumeracionHistoria ON dbo.Pacientes.IdTipoNumeracion = dbo.TiposNumeracionHistoria.IdTipoNumeracion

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
