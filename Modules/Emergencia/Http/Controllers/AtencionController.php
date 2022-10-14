<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHNegocios\AtencionEmerg;
use App\SIGH\SIGHNegocios\ReporteCaja;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\AtencionRequest;
use Modules\Emergencia\Http\Resources\AtencionEnRecetaResource;
use Modules\Emergencia\Http\Resources\AtencionFormResource;
use Modules\Emergencia\Http\Resources\AtencionResource;

class AtencionController extends Controller
{
    public function index(Request $request)
    {
        $query = Atencion::with([
            'FuenteFinanciamiento',
            'ServicioEgreso',
            'Paciente.tipoNumeracionHistoria',
            'estancias'
        ])
        ->where('IdTipoServicio', [2, 4])
        ->where('EsPacienteExterno', '<>', 1);

        if($Fecha = $request->Fecha){
            $query->whereDate('FechaIngreso', $Fecha);
        }

        if($IdServicio = $request->IdServicio){
            $query->where('IdServicioEgreso', $IdServicio);
        }

        if($NroDocumento = $request->NroDocumento){
            $query->whereHas('paciente', function($query) use($NroDocumento){
                return $query->where([
                    'IdDocIdentidad' => 1,
                    'NroDocumento' => $NroDocumento,
                ]);
            });
        }

        if($NroHistoriaClinica = $request->NroHistoriaClinica){
            $query->whereHas('paciente', function($query) use($NroHistoriaClinica){
                return $query->where([
                    'NroHistoriaClinica' => $NroHistoriaClinica,
                ]);
            });
        }

        if($ApellidosNombres = $request->ApellidosNombres){
            $ApellidosNombres = str_replace(" ", "", $ApellidosNombres);
            $query->whereHas('paciente', function($query) use($ApellidosNombres){
                return $query->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$ApellidosNombres%'");
            });
        }

        $data = $query->orderBy('FechaIngreso', 'desc')
        ->orderBy('HoraIngreso', 'desc')
        ->paginate(10);

        return AtencionResource::collection($data);
    }

    public function store(AtencionRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencionEmerg = new AtencionEmerg();
            $atencionEmerg->registrar($request);
            $atencion = $atencionEmerg->atencion;

            // dd('atencion creada', $atencion->toArray());
            // $lcApP = $atencionEmerg->verSiTieneServicioAutomaticoPorEstancia();
            // $message = "Los datos se agregaron correctamente para la Historia N°: ".$atencion->paciente->NroHistoriaClinica." N° Cuenta: ".$atencion->IdCuentaAtencion.' '.$lcApP;
            // $report = new ReporteCaja();
            // $report->ImpresionPreCuenta($atencion->IdAtencion, 'EMERGENCIA');

            //             CambiarEstado // TODO: depende de un procedimiento que no existe en db jaen
            //             mo_AdminArchivoClinico.generadorNroHistoriaClinicaActualizaNroAutomaticoDeHistoriaClinica oConexion
            //             Me.btnImprimir.Enabled = True
            //             Me.btnImprimir.Visible = False
            //             Me.btnAceptar.Enabled = False
            //             Me.btnNuevoAdmisionHospDetalle.Visible = True
            //             '****************************************************

            //             If Me.chkPacienteNuevo.Value = 1 Then
            //                btnImprimeFiliacion.Enabled = True
            //             End If

            //             If wxParametro357 = "S" Then
            //                 If txtNroCuenta.Text <> "" Then ImprimePreCuenta 'Impresion directa del ticket de admision en Hospitalizacion y emergencia
            //             End If
            //             If ml_TipoServicio = sghEmergenciaConsultorios Then
            //                 If mo_Atenciones.IdFuenteFinanciamiento = sghFuenteFinanciamiento.sghFFSIS And lcElServicioUsaGalenHos = "S" Then
            //                      ml_sis = 1
            //                      btnImprimeFichaSIS_Click
            //                      btnImprimeFichaSIS.Visible = False
            //                 End If
            //             End If

            // return new AtencionResource($atencion);
            // return response()->json('Datos Guardados!');
            DB::connection('sigh')->commit();
            return new AtencionResource($atencion);
            // return response()->json('Datos Guardados!');
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(AtencionRequest $request, Atencion $atencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {

            return response()->json('Datos Guardados!');
            DB::connection('sigh')->commit();
            return response()->json('Datos Guardados!');
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Atencion $atencion)
    {
        $data = new AtencionFormResource($atencion);
        return $data;
    }

    public function destroy($id)
    {
        dd('destroy', $id);
    }

    public function showEnReceta(Atencion $atencion)
    {
        $data = new AtencionEnRecetaResource($atencion);
        return $data;
    }


}
