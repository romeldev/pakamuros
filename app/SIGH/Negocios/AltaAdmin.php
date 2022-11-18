<?php

namespace App\SIGH\Negocios;

use App\Models\Diagnostico;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\SisFiliacion;
use Carbon\Carbon;
use sghEstadoCuenta;
use sghTiposDiagnostico;
use sghTipoServicio;

class AltaAdmin {

    protected $atencion;

    public $request;

    function __construct($IdAtencion) {

        $this->atencion = Atencion::find($IdAtencion);

        $this->request = request();
    }

    public static function save($IdAtencion): Atencion
    {
        $alta = new AltaAdmin($IdAtencion);

        // CARGA DATOS DE LA CUENTA ATENCION
        $alta->saveCuenta();

        // CARGA DATOS DE LA CUENTA ATENCION
        $alta->saveAtencion();


        // CARGA DATOS DE DIAGNOSTICOS DE INGRESO
        // $alta->saveAtencion();

        // CARGA DATOS DE DIAGNOSTICOS DE EGRESO

        $alta->saveDiagnosticos(sghTiposDiagnostico::sghHospitalizacionIngreso, $this->request->diagnosticosEgreso);
        // $alta->saveDiagnosticos(sghTiposDiagnostico::sghHospitalizacionEgreso, $this->request->diagnosticosComplicaciones);
        // $alta->saveDiagnosticos(sghTiposDiagnostico::sghHospitalizacionNacimiento, $this->request->diagnosticosNacimientos);
        // $alta->saveDiagnosticos(sghTiposDiagnostico::sghHospitalizacionComplicaciones, $this->request->diagnosticosMortalidad);





        return $alta->getAtencion();
    }

    public function saveCuenta()
    {
        $ultimaEstancia = $this->atencion->ultimaEstancia;
        if($ultimoServicio = $ultimaEstancia->servicio){
            if( $this->atencion->IdTipoServicio == sghTipoServicio::sghEmergenciaConsultorios ){
                if($ultimoServicio->EsObservacionEmergencia) {
                    $this->atencion->cuenta->IdEstado = sghEstadoCuenta::sghNoLlegaAlServicioHospitalizado;
                }else {
                    $this->atencion->cuenta->IdEstado = 1;
                }
            }else {
                $this->atencion->cuenta->IdEstado = 1;
            }
        }
    }

    public function saveAtencion()
    {
        $fechaHoraEgreso = Carbon::parse($this->request->FechaHoraEgreso);
        $fechaHoraEgresoAdm = Carbon::parse($this->request->FechaHoraEgresoAdm);

        $this->atencion->IdDestinoAtencion = $this->request->IdDestinoAtencion;
        $this->atencion->FechaEgreso = $fechaHoraEgreso;
        $this->atencion->HoraEgreso = $fechaHoraEgreso->format('H:i');
        $this->atencion->FechaEgresoAdministrativo = $fechaHoraEgresoAdm;
        $this->atencion->HoraEgresoAdministrativo = $fechaHoraEgresoAdm->format('H:i');
        // $this->atencion->IdCamaEgreso = $this->request->IdCamaEgreso;
        $this->atencion->IdCondicionAlta = $this->request->IdCondicionAlta;

        if($ultimaEstancia = $this->atencion->ultimaEstancia) {
            $this->atencion->IdServicioEgreso = $ultimaEstancia->IdServicio;
            $this->atencion->IdCamaEgreso = null;
        }else {
            // TODO: verificar de donde cargan el servicio de egreso a la vista
            $this->atencion->IdServicioEgreso = $this->request->IdServicioEgreso;
        }

        $this->atencion->IdTipoAlta = $this->request->IdTipoAlta;
        $this->atencion->IdMedicoEgreso = $this->request->IdMedicoEgreso;

        // dd('atencion', $this->atencion->toArray());


        // COMPLETA LOS DATOS DE LA ATENCION
        $this->atencion->datosAdicionales->IdMedicoRespNacimiento = $this->request->IdMedicoRespNacimiento;
        $this->atencion->datosAdicionales->IdTipoReferenciaDestino = $this->request->IdTipoReferenciaDestino;

        if($this->request->IdTipoReferenciaDestino==1){ // es minsa
            $this->atencion->datosAdicionales->IdEstablecimientoDestino = $this->request->IdEstablecimientoDestino;
            $this->atencion->datosAdicionales->IdEstablecimientoNoMinsaDestino = null;
        }else {
            $this->atencion->datosAdicionales->IdEstablecimientoDestino = null;
            $this->atencion->datosAdicionales->IdEstablecimientoNoMinsaDestino = $this->request->IdEstablecimientoDestino;
        }

        $this->atencion->datosAdicionales->TieneNecropsia = $this->request->TieneNecropsia? true: false;
        $this->atencion->datosAdicionales->HuboInfeccionIntraHospitalaria = false; //TODO: verificar como se genera
        $this->atencion->datosAdicionales->NroReferenciaDestino = $this->request->NroReferenciaDestino;

        if($this->atencion->servicioEgreso->UsaFUA) {
            if( $this->atencion->datosAdicionales->IdSiaSis==0 && trim($this->atencion->datosAdicionales->SisCodigo)=='' && parametro(302) == 'S'){
                $paciente = $this->atencion->paciente;
                $filiacion = SisFiliacion::buscarPorPaciente(
                    $paciente->PrimerNombre,
                    $paciente->SegundoNombre,
                    $paciente->ApellidoPaterno,
                    $paciente->ApellidoMaterno,
                    $paciente->FechaNacimiento,
                );
                if($filiacion) {
                    $this->atencion->datosAdicionales->IdSiaSis = $filiacion->idSiasis;
                    $this->atencion->datosAdicionales->SisCodigo = $filiacion->Codigo;
                }
            }
        }
        // dd('datosAdicionales', $this->atencion->datosAdicionales->toArray());
    }

    public function saveDiagnosticos($IdClasificacion, $diagnosticos)
    {

    }

    public function saveDiagnosticos2()
    {
        $diagnosticosEgreso = collect($this->request->diagnosticosEgreso);
        $diagnosticosComplicaciones = collect($this->request->diagnosticosComplicaciones);
        $diagnosticosNacimientos = collect($this->request->diagnosticosNacimientos);
        $diagnosticosMortalidad = collect($this->request->diagnosticosMortalidad);


        //cargar a memoria todos los diagnosticos que se van a utilizar (para optimizar la operacion en db)
        $dxIds = collect([])
        ->merge($diagnosticosEgreso->pluck('IdDiagnostico'))
        ->merge($diagnosticosComplicaciones->pluck('IdDiagnostico'))
        ->merge($diagnosticosNacimientos->pluck('IdDiagnostico'))
        ->merge($diagnosticosMortalidad->pluck('IdDiagnostico'));

        $diagnosticosDB = Diagnostico::whereIn('IdDiagnostico', $dxIds)->get();

        $diagnosticosEgreso = $diagnosticosEgreso->map(function($row) use($diagnosticosDB) {

            $diagnostico = $diagnosticosDB->firstWhere('IdDiagnostico', $row['IdDiagnostico']);

            dd($diagnostico->toArray());

            return new AtencionDiagnostico([
                'IdClasificacionDx' => $row['IdClasificacionDx'],
                'IdDiagnostico' => $row['IdDiagnostico'],
                'IdSubclasificacionDx' => $row['IdSubclasificacionDx'],
                'labConfHIS' => $row['labConfHIS'],
                'GrupoHIS' => $row['GrupoHIS'],
                'SubGrupoHIS' => $row['SubGrupoHIS'],
                'idordenDx' => $row['IdOrdenDx'],
            ]);
        });

        dd($diagnosticosDB);
        // '---------------------------------------------------------------------------------
        // '           CARGA DATOS DE LOS DIAGNOSTICOS
        // '---------------------------------------------------------------------------------
        // Dim oRow As SSRow
        // Dim oDiagnostico As DOAtencionDiagnostico
        // Set oRow = UserControl.grdDiagnosticos.GetRow(ssChildRowFirst)
        // 'Modificado por JR
        // If Not oRow Is Nothing Then
        //     'Para el primero
        //     If oDiagnosticos.Count < 1 Or (oDiagnosticos.Count > 0 And ml_TipoDiagnostico = 3) Then
        //     Set oDiagnostico = New DOAtencionDiagnostico
        //     oDiagnostico.IdAtencionDiagnostico = 0
        //     oDiagnostico.IdAtencion = ml_IdAtencion
        //     oDiagnostico.IdDiagnostico = oRow.Cells("IdDiagnostico").Value
        //     oDiagnostico.IdClasificacionDx = ml_TipoDiagnostico
        //     oDiagnostico.IdSubclasificacionDx = IIf(IsNull(oRow.Cells("IdTipoDiagnostico").Value), 0, oRow.Cells("IdTipoDiagnostico").Value)
        //     oDiagnostico.IdUsuarioAuditoria = ml_IdUsuario
        //     oDiagnostico.labConfHIS = IIf(IsNull(oRow.Cells("labConfHIS").Value), "", oRow.Cells("labConfHIS").Value)
        //     oDiagnostico.idOrdenDx = IIf(IsNull(oRow.Cells("idordenDx").Value), 0, oRow.Cells("idordenDx").Value)
        //     oDiagnosticos.Add oDiagnostico
        //     End If

        //     'Para los siguientes
        //     Dim diag As Object
        //     Dim nameList As String
        //     Dim valido As Integer

        //     Do While oRow.HasNextSibling
        //         Set oRow = oRow.GetSibling(ssSiblingRowNext)
        //         Set oDiagnostico = New DOAtencionDiagnostico
        //         valido = 1
        //         For Each diag In oDiagnosticos
        //         nameList = diag.IdDiagnostico
        //             If oRow.Cells("IdDiagnostico").Value = nameList Then
        //                 valido = 0
        //             End If
        //         Next diag

        //         If valido = 1 Then
        //         oDiagnostico.IdAtencionDiagnostico = 0
        //             oDiagnostico.IdAtencion = ml_IdAtencion
        //             oDiagnostico.IdDiagnostico = oRow.Cells("IdDiagnostico").Value
        //             oDiagnostico.IdClasificacionDx = ml_TipoDiagnostico
        //             oDiagnostico.IdSubclasificacionDx = IIf(IsNull(oRow.Cells("IdTipoDiagnostico").Value), 0, oRow.Cells("IdTipoDiagnostico").Value)
        //             oDiagnostico.IdUsuarioAuditoria = ml_IdUsuario
        //             oDiagnostico.labConfHIS = IIf(IsNull(oRow.Cells("labConfHIS").Value), "", oRow.Cells("labConfHIS").Value)
        //             oDiagnostico.idOrdenDx = IIf(IsNull(oRow.Cells("idordenDx").Value), 3, oRow.Cells("idordenDx").Value)
        //             oDiagnosticos.Add oDiagnostico
        //         End If
        //     Loop
        // End If


    }



    public function getAtencion(): Atencion
    {
        return $this->atencion;
    }
}
