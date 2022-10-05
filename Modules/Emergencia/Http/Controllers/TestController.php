<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Procedure;
use App\Services\ProcedureSIS;
use App\Services\SISFiliacionService;
use App\SIGH\SIGHCommon\Autogenerado;
use App\SIGH\SIGHCommon\Departamento;
use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHCommon\AtencionDatosAdicionales;
use App\SIGH\SIGHCommon\AtencionDiagnostico;
use App\SIGH\SIGHCommon\AtencionEmergencia;
use App\SIGH\SIGHCommon\CuentaAtencion;
use App\SIGH\SIGHCommon\EstanciaHospitalaria;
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
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request as Psr7Request;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use sghTipoEstados;
use sghTipoServicio;

use Illuminate\Support\Facades\Http;

class TestController extends Controller
{
    public function index(Request $request)
    {
        $params = [
            'TipoDocumento' => 1,
            'NroDocumento' => '72918104',
            'Disa' => null,
            'TipoFormato' => null,
            'NroContrato' => null,
            'Correlativo' => null,
        ];

        $data = SISFiliacionService::consulta(1, $params);

        $IdError = $data['IdError']?? -1;

        if($IdError==0){
            $filiacion = SISFiliacionService::registraActualiza($data);
            dd($filiacion->toArray());
        }
    }

    public function consultaSIS(Request $request)
    {
        $params = [
            'TipoDocumento' => 1,
            'NroDocumento' => '45721251',
            'Disa' => null,
            'TipoFormato' => null,
            'NroContrato' => null,
            'Correlativo' => null,
        ];

        $data = SISFiliacionService::consulta(1, $params);

        $IdError = $data['IdError']?? null;

        if($IdError==null){
            SISFiliacionService::registraActualiza($data);
        }
    }
}
