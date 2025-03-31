<?php

namespace Modules\Emergencia\Models;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Maestra\ClasificacionDx;
use App\SIGH\Models\Maestra\EstadoAtencion;
use App\SIGH\Models\Maestra\EstadoCuenta;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use App\SIGH\Models\Maestra\OrigenAtencion;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use App\SIGH\Models\Maestra\TipoServicio;

class Admision extends Atencion
{
    public static function buildFromCuentaOrigen($IdCuenta)
    {
        $atencionOrigen = Atencion::where('IdCuentaAtencion', $IdCuenta)->first();
        $paciente = $atencionOrigen->Paciente;

        $atencion = new static();
        $atencion->IdTipoServicio = TipoServicio::HOSPITALIZACION;
        $atencion->FechaIngreso = now()->format('Y-m-d');
        $atencion->HoraIngreso = now()->format('H:i');
        $atencion->IdCuentaOrigen = $atencionOrigen->IdCuenta;
        $atencion->idEstadoAtencion = EstadoAtencion::REGISTRADO;
        $atencion->Cuenta->IdEstado = EstadoCuenta::ABIERTO;


        if($atencionOrigen->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA) {

            if($atencionOrigen->Origen->Codigo === 'R'){ // referencia
                $origenHosp = OrigenAtencion::where('TipoServicioHosp', 1)->where('Codigo', 'R')->first();
                $atencion->IdOrigenAtencion = $origenHosp->IdOrigenAtencion;
            }else {// C.E
                $origenHosp = OrigenAtencion::where('TipoServicioHosp', 1)->where('Codigo', 'X')->first();
                $atencion->IdOrigenAtencion = $origenHosp->IdOrigenAtencion;
            }

            // DIAGNOSTICOS DE INGRESO - CONSULTA EXTERNA
            $diagnosticos = $atencionOrigen->Diagnosticos->map(function($dx){
                $tipo = SubClasificacionDx::where('IdClasificacionDx', ClasificacionDx::INGRESO_EMER_HOSP)
                    ->where('Codigo', $dx->SubClasificacionDx->Codigo)
                    ->first();

                $model = new AtencionDiagnostico();
                $model->IdClasificacionDx = ClasificacionDx::INGRESO_EMER_HOSP;
                $model->IdDiagnostico = $dx->IdDiagnostico;
                $model->IdTipo = $tipo? $tipo->IdSubclasificacionDx: null;
                $model->IdOrden = 1; // PRINCIPAL
                return $model;
            });
            $atencion->setRelation('DiagnosticosIngreso', $diagnosticos);
        }else {
            if($atencionOrigen->Origen->Codigo === 'R'){
                $origenHosp = OrigenAtencion::where('TipoServicioHosp', 1)->where('Codigo', 'R')->first();
                $atencion->IdOrigenAtencion = $origenHosp->IdOrigenAtencion;
            }else {
                // dd('no entra a admision por referencia');
                $esObservacion = $atencionOrigen->EstanciaActual->Servicio->EsObservacionEmergencia===true;
                if($esObservacion) {
                    $origenHosp = OrigenAtencion::where('TipoServicioHosp', 1)->where('Codigo', 'O')->first(); // Observacion emergemcia
                }else {
                    $origenHosp = OrigenAtencion::where('TipoServicioHosp', 1)->where('Codigo', 'E')->first(); // consultorio emergencia
                }
                $atencion->IdOrigenAtencion = $origenHosp->IdOrigenAtencion;
            }

            // DIAGNOSTICOS DE EGRESO - EMERGENCIA
            $diagnosticos = $atencionOrigen->DiagnosticosEgreso->map(function($dx){
                $tipo = SubClasificacionDx::where('IdClasificacionDx', ClasificacionDx::INGRESO_EMER_HOSP)
                    ->where('Codigo', $dx->SubClasificacionDx->Codigo)
                    ->first();

                $model = new AtencionDiagnostico();
                $model->IdClasificacionDx = ClasificacionDx::INGRESO_EMER_HOSP;
                $model->IdDiagnostico = $dx->IdDiagnostico;
                $model->IdTipo = $tipo? $tipo->IdSubclasificacionDx: null;
                $model->IdOrden = $dx->IdOrden? (int)$dx->IdOrden: null; // PRINCIPAL
                return $model;
            });
            $atencion->setRelation('DiagnosticosIngreso', $diagnosticos);
        }

        $atencion->IdPaciente = $paciente->IdPaciente;
        $atencion->setRelation('Paciente', $paciente);

        $edad = Paciente::calcularEdad($paciente->FechaNacimiento, $atencion->FechaHoraIngreso);
        $atencion->IdTipoEdad = $edad['TipoEdad'];
        $atencion->Edad = $edad['Edad'];
        
        // CARGO DATOS DE REFERENCIA
        $atencion->DatosAdicionales->IdEstablecimientoOrigen = $atencionOrigen->DatosAdicionales->IdEstablecimientoOrigen;
        $atencion->DatosAdicionales->IdEstablecimientoNoMinsaOrigen = $atencionOrigen->DatosAdicionales->IdEstablecimientoNoMinsaOrigen;
        $atencion->DatosAdicionales->NroReferenciaOrigen = $atencionOrigen->DatosAdicionales->NroReferenciaOrigen;
        $atencion->DatosAdicionales->IdReferenciaOrigen = $atencionOrigen->DatosAdicionales->IdReferenciaOrigen;
        $atencion->DatosAdicionales->FechaReferencia = $atencionOrigen->DatosAdicionales->FechaReferencia;
        $atencion->DatosAdicionales->IdTipoReferenciaOrigen = $atencionOrigen->DatosAdicionales->IdTipoReferenciaOrigen;

        $atencion->IdTipoFinanciamiento = $atencionOrigen->IdFormaPago;
        $atencion->idFuenteFinanciamiento = $atencionOrigen->idFuenteFinanciamiento;


        return $atencion;
    }

    public static function buildFromTriajeIngreso($IdTriaje)
    {
        $triajeIngreso = Triaje::find($IdTriaje);
        $ingreso = $triajeIngreso->Ingreso;

        $atencion = new static();
        $atencion->IdTipoServicio = TipoServicio::EMERGENCIA;
        $atencion->FechaIngreso = now()->format('Y-m-d');
        $atencion->HoraIngreso = now()->format('H:i');
        $atencion->IdTriajeIngreso = $triajeIngreso->IdTriaje;

        $atencion->IdOrigenAtencion = $ingreso->IdOrigenAtencion;
        $atencion->IdServicioIngreso = $triajeIngreso->IdServicio;
        $atencion->IdTipoGravedad = $triajeIngreso->IdTipoGravedad;
        $atencion->idEstadoAtencion = EstadoAtencion::REGISTRADO;
        $atencion->Cuenta->IdEstado = EstadoCuenta::ABIERTO;

        if($triajeIngreso->Servicio->EsTriaje) {
            $atencion->IdMedicoIngreso = $triajeIngreso->Usuario->Medico->IdMedico;
        }

        if($ingreso->IdSiaSis) {
            $atencion->idFuenteFinanciamiento = FuenteFinanciamiento::SIS;
            $atencion->IdTipoFinanciamiento = TipoFinanciamiento::SIS;
        }

        // buscar al paciente
        $paciente = Paciente::where('IdDocIdentidad', $ingreso->IdDocIdentidad)
            ->where('NroDocumento', $ingreso->NroDocumento)
            ->first();

        if($paciente) {
            $atencion->IdPaciente = $paciente->IdPaciente;
            $atencion->setRelation('Paciente', $paciente);
            $edad = Paciente::calcularEdad($ingreso->FechaNacimiento, $atencion->FechaHoraIngreso);
            $atencion->IdTipoEdad = $edad['TipoEdad'];
            $atencion->Edad = $edad['Edad'];
        }else {
            if($ingreso->FechaNacimiento) {
                $edad = Paciente::calcularEdad($ingreso->FechaNacimiento, $atencion->FechaHoraIngreso);
                $atencion->IdTipoEdad = $edad['TipoEdad'];
                $atencion->Edad = $edad['Edad'];
            }
        }


        $atencion->setRelation('TriajeIngreso', $triajeIngreso);

        // DATOS ADICIONALES
        $atencion->DatosAdicionales->IdSiaSis = $ingreso->IdSiaSis;
        $atencion->DatosAdicionales->NombreAcompaniante = $ingreso->AcompanianteNombre;

        // ATENCION DE EMERGENCIA
        $atencion->AtencionEmergencia->IdCausaExternaMorbilidad = $triajeIngreso->IdCausaExternaMorbilidad;

        // DIAGNOSTICOS DE INGRESO
        $diagnosticos = $triajeIngreso->TriajeDiagnosticos->map(function($dx){
            $model = new AtencionDiagnostico();
            $model->IdClasificacionDx = ClasificacionDx::INGRESO_EMER_HOSP;
            $model->IdDiagnostico = $dx->IdDiagnostico;
            $model->IdTipo = $dx->IdSubclasificacionDx;
            $model->IdOrden = $dx->IdOrdenDx;
            return $model;
        });
        $atencion->setRelation('DiagnosticosIngreso', $diagnosticos);

        return $atencion;
    }
}