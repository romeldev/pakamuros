<?php

namespace Modules\Emergencia\Http\Requests;

use App\Models\Configuracion\FactCatalogoServicios;
use App\Services\Parametros;
use App\Services\Procedure;
use App\SIGH\SIGHCommon\FactCatalogoServicio;
use App\SIGH\SIGHCommon\Servicio;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use sghOpciones;
use sghTipoServicio;

class RegitrarAdminHosRequest extends FormRequest
{
    /**
     * Determina si el usuario tiene autorización
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     *  Reglas de validación que se aplicaran al request
     * @return array
     */
    public function rules()
    {
        $rules = [];

        //  VALIDA DATOS DE LA CUENTA DE ATENCION
        $rules['registro.IdMedicoIngreso'] = ['required'];
        $rules['financiamiento.IdFuenteFinanciamiento'] = ['required'];

        // VALIDA DATOS DE LA ATENCION
        $rules['registro.IdTipoServicio'] = ['required'];
        $rules['registro.IdServicioIngreso'] = ['required', 'exists:sqlsrv_sigh.Servicios,IdServicio']; //txtIdServicioIngreso
        $rules['registro.FechaIngreso'] = ['required', 'date', 'before_or_equal:now' ];
        $rules['registro.HoraIngreso'] = ['required'];

        // PROPIOS
        $rules['registro.ComoLLego'] = ['required'];
        $rules['registro.EstadoLLego'] = ['required'];

        $rules['financiamiento.IdFormaPago'] = ['required'];

        if( Parametros::SeleccionaFilaParametro('342') == "N") {
            $rules['causas.IdCausaExternaMorbilidad'] = ['required'];
        }

        // VALIDA DATOS DE PACIENTES
        $wxParametro282 = Parametros::SeleccionaFilaParametro('282');
        $wxParametro333 = Parametros::SeleccionaFilaParametro('333');

        $tipoGenHistoria = $this['paciente.historia.IdTipoNumeracion'];
        if(!$tipoGenHistoria){
            $rules['paciente.historia.IdTipoNumeracion'] = ['required'];
        }else if($tipoGenHistoria=='2') { // si es manual
            $rules['paciente.historia.NroHistoriaClinica'] = ['required'];
        }

        $isNN = $this['paciente.historia.nn'];

        if(!$isNN){
            $rules['paciente.datos.ApellidoPaterno'] = ['required', 'alpha'];
            $rules['paciente.datos.ApellidoMaterno'] = ['required', 'alpha'];
            $rules['paciente.datos.PrimerNombre'] = ['required', 'alpha'];

            $rules['paciente.ubigeo.DireccionDomicilio'] = ['required'];

            if($this['paciente.datos.FechaNacimiento']) {
                $rules['paciente.datos.FechaNacimiento'] = ['date'];
            }else {
                //TODO si no tiene fecha de nacimiento validar que tenga edad y medida
                $rules['paciente.datos.Edad'] = ['required', 'integer', 'gte:0' ];
                $rules['paciente.datos.IdTipoEdad'] = ['required'];
            }

            $rules['paciente.datos.IdTipoSexo'] = ['required'];
            $rules['paciente.datos.IdEtnia'] = ['required'];
            $rules['paciente.datos.IdIdioma'] = ['required'];

            if($this['paciente.datos.Email']) $rules['paciente.datos.Email'] = ['required', 'email'];
            if($this['paciente.datos.Telefono']) $rules['paciente.datos.Telefono'] = ['required', 'digits_between:6,15'];

            //  If wxParametro282 = "S" And wxParametro333 = "S" Then  'solo para CS y que se exija el ingreso
            //                 If Trim(txtSector.Text) = "" Then
            //                 sMensajeLocal = sMensajeLocal + vbCrLf + "Debe registrar el SECTOR (por ser un CS/PS)" '+ Chr(13)
            //                 End If
            //                 If Trim(lblSectorista.Caption) = "" Then
            //                 sMensajeLocal = sMensajeLocal + vbCrLf + "Elija el SECTORISTA (por ser un CS/PS)" '+ Chr(13)
            //                 End If
            //         End If
            if($wxParametro282=='S' && $wxParametro333=='S'){ //solo para CS y que se exija el ingreso
                dd('implementar validacion sector');
            }
        }else { // es NN
            $rules['paciente.datos.IdTipoSexo'] = ['required'];
            $rules['paciente.datos.Edad'] = ['required', 'integer', 'gte:0'];
            $rules['paciente.datos.IdTipoEdad'] = ['required', 'integer', 'gte:0'];
        }


        if( $this['registro.IdTipoServicio']==1) { //SOLO: consulta externa
            $rules['paciente.ubigeo.IdDistritoProcedencia'] = ['required'];
        }

        $rules['paciente.historia.FechaCreacion'] = ['required', 'date'];
        $rules['paciente.ubigeo.IdDistritoDomicilio'] = ['required'];


        // ValidarReglas 3er paso
        if($IdOrigenAtencion = $this['registro.IdOrigenAtencion']){
            $C = 21; $R = 22; $J=35; $N=55;

            if( $IdOrigenAtencion == $R || $IdOrigenAtencion == $C) {
                $rules['referencia.IdTipoReferenciaOrigen'] = ['required'];
                $rules['referencia.NroReferenciaOrigen'] = ['required'];
            }


            $fechaIngreso = $this['registro.FechaIngreso']? Carbon::parse($this['registro.FechaIngreso']): null;
            $anioIngreso = $fechaIngreso? $fechaIngreso->format('Y'): 0;
            if($this['registro.IdTipoServicio'] == sghTipoServicio::sghHospitalizacion && ($IdOrigenAtencion == $J || $IdOrigenAtencion == $N) && $anioIngreso > 2010 ) {
                dd('TODO: analizar en hospitalizacion');
                // '**ojo***eliminar esta validacion 2010 cuando sea necesaria
                // if($lnIdNacimientoSeleccionado = 0 && ($lblMadreText = "" && $this->mo_Pacientes->Nombremadre == "") {       //'debb-05/03/12
                //     $rules['paciente.tutor.TutorPrimerNombre'] = ['required'];
                //     $messages['paciente.tutor.TutorPrimerNombre.required'] = ['Por favor ingrese el Nombre de la Madre'];
                // }
            }
        }

        //TODO: analizar "mb_EsObservacionEmergencia"
        $mb_EsObservacionEmergencia = true; //test
        if ( $this->miOpcion == sghOpciones::sghAgregar &&
            $mb_EsObservacionEmergencia == true &&
            $this->ml_TipoServicio == sghTipoServicio::sghEmergenciaConsultorios &&
            !$this['registro.IdCamaIngreso']){ //'09/08/2011
            // MsgBox "Por favor seleccione la CAMA de Observaci�n de Emergencia", vbInformation, Me.Caption

            $rules['registro.IdCamaIngreso'] = ['required'];
            $messages['registro.IdCamaIngreso.required'] = ['Por favor seleccione la CAMA de Observacion de Emergencia'];
        }

        if($this['registro.IdTipoServicio'] == sghTipoServicio::sghEmergenciaConsultorios){
            $rules['registro.IdOrigenAtencion'] = ['required'];
            $rules['registro.IdTipoGravedad'] = ['required'];
            $rules['causas.IdCausaExternaMorbilidad'] = ['required'];
        }

        // TODO:: analizar recuperar parametro $ml_sis
        $wxParametro322 = Parametros::SeleccionaFilaParametro('322');
        $idFuenteFinanciamiento = $this['financiamiento.IdFuenteFinanciamiento'];
        $ml_sis = -1; // dev
        $SIS = 3;

        if( $wxParametro322 == "S" && $ml_sis == 1 && $idFuenteFinanciamiento != $SIS) {
            $rules['financiamiento.FinanciamientoNoElegible'] = ['required'];
            $messages['financiamiento.FinanciamientoNoElegible.required'] = "No puede elegir ese Tipo de Financiamiento";
        }else if ($wxParametro322 == "S" && $ml_sis == 0 && $idFuenteFinanciamiento == $SIS) {
            $rules['FinanciamientoNoElegible'] = ['required'];
            $messages['FinanciamientoNoElegible.required'] = "No puede elegir ese Tipo de Financiamiento";
        }

        return $rules;
    }

    // VALIDAR REGLAS
    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                // ValidarReglas 3er paso

                //validar edad y sexo en el servicio de atencion
                if( $errors = $this->ValidaEdadMaximaYSexoSegunServicioHosp() ){
                    foreach($errors as $key => $message) $validator->errors()->add($key, $message);
                }

                // Validar que la cama no este ocupada
                if( $errors = $this->validarCamaDisponible() ){
                    foreach($errors as $key => $message) $validator->errors()->add($key, $message);
                }

                // 'Si tiene algun servicio del dpto de cirugia , ginecologia y obstetricia


                // 'Valida la infeccion intrahospitalaria

            });
        }

    }

    public function validarCamaDisponible()
    {
        $errors = null;

        if( $this->miOpcion == sghOpciones::sghModificar && $this->mo_NroServiciosQuePasoElPaciente == 1)
        {
            $camas = Procedure::CamasSeleccionarDisponibilidadPorServicioUbicacionActual($this['registro.IdServicioIngreso']);
            $NroHistoriaClinica = $this['paciente.historia.NroHistoriaClinica'];

            $CodigoCamaIngreso = $this['registro.CodigoCamaIngreso'];

            foreach($camas as $cama){
                $codigoCama = trim($cama->Codigo); 
                if(  $codigoCama == $CodigoCamaIngreso){
                    if($cama->NroHistoriaClinica && $NroHistoriaClinica != $cama->NroHistoriaClinica){
                        $nombrePaciente = "$cama->ApellidoPaterno $cama->ApellidoMaterno $cama->PrimerNombre $cama->SegundoNombre"; 
                        $errors[] = "La cama $codigoCama se encuentra ocupada por (HC: $cama->NroHistoriaClinica $nombrePaciente";
                    }
                }
            }
        }

        return $errors;
    }

    public function calEdadEnDias() {
        $edadEnDias = 0;
        if($fechaNac = $this['paciente.datos.FechaNacimiento']){
            $horaNac = $this['paciente.datos.HoraNacimiento'];

            $fechaHoraNac = $horaNac? $fechaNac.' '.$horaNac: $fechaNac;
            $fechaHoraNac = Carbon::parse($fechaHoraNac);
            $edadEnDias = now()->diffInDays($fechaHoraNac);
        }else if($this['paciente.datos.Edad'] && $this['paciente.datos.IdTipoEdad']){

            $Edad = $this['paciente.datos.Edad'];
            $IdTipoEdad = $this['paciente.datos.IdTipoEdad'];

            if($IdTipoEdad==1) { //años
                $edadEnDias = $Edad * 365;
            }else if($IdTipoEdad==2) { //meses
                $edadEnDias = $Edad * 30;
            }else if($IdTipoEdad==3) { //dias
                $edadEnDias = $Edad;
            }else if($IdTipoEdad==4) { //horas
                $edadEnDias = 1;
            }
        }
        return $edadEnDias;
    }

    public function ValidaEdadMaximaYSexoSegunServicioHosp()
    {
        $errors = null;

        $edadEnDias = $this->calEdadEnDias();
        $servicio = Servicio::find($this['registro.IdServicioIngreso']);

        if( !($edadEnDias >= $servicio->MinimaEdad && $edadEnDias <= $servicio->maximaEdad)) {
            $errors['servicio_edad_invalida'] = "La edad es invalida en el servicio";
        }

        if( $servicio->soloTipoSexo!=3 && $servicio->soloTipoSexo!=$this['paciente.datos.IdTipoSexo'] ) {
            $errors['servicio_edad_invalida'] = "La sexo es invalido en el servicio";
        }

        return $errors;
    }


    /**
     * Como se mostrara el mensaje
     * @return array
     */
    public function attributes()
    {
        return [
            'inventario_id'         => 'inventario',
            'ano_eje'               => 'Año de ejecución',
            'pecosa'                => 'pecosa'
        ];
    }
    /**
     * Espeficia el mensaje de un validación
     * @return array
     */
    public function messages()
    {
        return [
            'pecosa.uniquepecosaforalmacen' => 'PECOSA YA PROCESADA',
        ];
    }
}
