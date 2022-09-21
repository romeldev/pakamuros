<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Procedure;
use App\SIGH\SIGHCommon\DOAtencion;
use App\SIGH\SIGHCommon\DoAtencionDatosAdicionales;
use App\SIGH\SIGHCommon\DOAtencionDiagnostico;
use App\SIGH\SIGHCommon\DOAtencionEmergencia;
use App\SIGH\SIGHCommon\DOCuentaAtencion;
use App\SIGH\SIGHCommon\DOPaciente;
use App\SIGH\SIGHCommon\DoPacienteDatosAdd;
use App\SIGH\SIGHCommon\DOHistoriaClinica;
use App\SIGH\SIGHNegocios\ReglasAdminision;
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
        // If oDOServicio.esObservacionEmergencia = True And ml_TipoServicio = sghEmergenciaConsultorios Then '09/08/2011
        //                Me.lblNroCamaIngreso.Visible = True
        //                Me.txtNroCamaIngreso.Visible = True
        //                Me.btnVerDisponibilidadDeCamas.Visible = True 'A.Ya�ez Actualizado 16102014
        //             End If
    }
}
