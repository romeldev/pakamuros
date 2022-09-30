<?php

namespace Modules\Emergencia\Http\Requests;

use App\Models\Configuracion\FactCatalogoServicios;
use App\Services\Parametros;
use App\Services\Procedure;
use App\SIGH\SIGHCommon\Diagnostico;
use App\SIGH\SIGHCommon\FactCatalogoServicio;
use App\SIGH\SIGHCommon\Parametro;
use App\SIGH\SIGHCommon\Servicio;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use sghOpciones;
use sghTipoServicio;

class RegitrarAdminHosRequest extends FormRequest
{

    public $editMode = false;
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
        $this->editMode = $this['registro.IdAtencion']? true: false;

        $rules = [];

        $pacienteRules = $this->pacienteRules();

        $rules = array_merge($rules, $pacienteRules);

        //  VALIDA DATOS DE LA CUENTA DE ATENCION
        $rules['registro.IdMedicoIngreso'] = ['required'];
        $rules['financiamiento.IdFuenteFinanciamiento'] = ['required'];


        // VALIDA DATOS DE LA ATENCION
        $rules['registro.IdTipoServicio'] = ['required'];
        $rules['registro.IdServicioIngreso'] = ['required', 'exists:sqlsrv_sigh.Servicios,IdServicio']; //txtIdServicioIngreso
        $rules['registro.FechaIngreso'] = ['required', 'date', 'before_or_equal:now' ];
        $rules['registro.HoraIngreso'] = ['required'];

        // PROPIOS
        $rules['registro.comoLLego'] = ['required'];
        $rules['registro.idEstadoLlegada'] = ['required'];

        $rules['financiamiento.IdFormaPago'] = ['required'];


        if( Parametros::SeleccionaFilaParametro('342') == "N" && $this->editMode) {
            $rules['causas.IdCausaExternaMorbilidad'] = ['required'];
        }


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

        //Validar cama ingreso cuando depende del servicoi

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
            // $rules['registro.IdOrigenAtencion'] = ['required'];
            $rules['registro.IdTipoGravedad'] = ['required'];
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

    public function pacienteRules()
    {
        $rules['paciente.historia.IdTipoNumeracion'] = ['required'];
        $rules['paciente.historia.FechaCreacion'] = ['required', 'date'];
        $rules['paciente.ubigeo.IdDistritoDomicilio'] = ['required'];

        if($this['paciente.historia.IdTipoNumeracion'] == 2){ //manual
            $rules['paciente.historia.NroHistoriaClinica'] = ['required'];
        }

        $exigeDNI = Parametro::select(287);
        $exigeCentroPoblado = Parametro::select(282); //TODO: no se refiere al centro poblado en db jaen (evaluar)
        // $wxParametro282 = Parametros::SeleccionaFilaParametro('282');
        // $wxParametro333 = Parametros::SeleccionaFilaParametro('333');

        $IdDocIdentidad = $this['paciente.historia.IdDocIdentidad'];
        $FechaNacimiento = $this['paciente.datos.FechaNacimiento'];
        $isNN = $this['paciente.historia.nn'];

        if($isNN==false){
            if($exigeDNI=='S') {
                $rules['paciente.historia.NroDocumento'] = ['required'];
            }

            if($IdDocIdentidad==1) {
                $IdPaciente = $this['paciente.datos.IdPaciente']?? 'NULL';

                $rules['paciente.historia.NroDocumento'] = ['digits:8', "unique:sqlsrv_sigh.Pacientes,NroDocumento,$IdPaciente,IdPaciente,IdDocIdentidad,$IdDocIdentidad"];
            }

            $edad = $FechaNacimiento? Carbon::parse($FechaNacimiento)->age: 0;

            if( $edad < 18 && $IdDocIdentidad != "10" && ($IdDocIdentidad == "8" || $IdDocIdentidad == "9")) {
                $rules['paciente.tutor.TutorTipoDocumento'] = ['required'];
                if( $this['paciente.tutor.TutorTipoDocumento']==1 ){
                    $rules['paciente.tutor.TutorDocumento'] = ['required', 'digits:8'];
                }else {
                    $rules['paciente.tutor.TutorDocumento'] = ['required'];
                }
                $rules['paciente.tutor.TutorApellidoPaterno'] = ['required'];
                $rules['paciente.tutor.TutorApellidoMaterno'] = ['required'];
                $rules['paciente.tutor.TutorPrimerNombre'] = ['required'];
            }

            if($exigeCentroPoblado) {
                $rules['paciente.ubigeo.IdCentroPobladoDomicilio'] = ['required'];
            }

            $rules['paciente.datos.ApellidoPaterno'] = ['required', 'alpha'];
            $rules['paciente.datos.ApellidoMaterno'] = ['required', 'alpha'];
            $rules['paciente.datos.PrimerNombre'] = ['required', 'alpha'];

            $rules['paciente.ubigeo.DireccionDomicilio'] = ['required'];

            if($FechaNacimiento) {
                $rules['paciente.datos.FechaNacimiento'] = ['required', 'date', 'before_or_equal:now'];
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
            // if($wxParametro282=='S' && $wxParametro333=='S'){ //solo para CS y que se exija el ingreso
            //     dd('implementar validacion sector');
            // }
        }else { // es NN
            $rules['paciente.datos.IdTipoSexo'] = ['required'];
            $rules['paciente.datos.Edad'] = ['required', 'integer', 'gte:0'];
            $rules['paciente.datos.IdTipoEdad'] = ['required', 'integer', 'gte:0'];
        }

        //TODO: validar que el numero de historia ingresa no sea mayor que el generador db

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




            });
        }

    }

    public function HuboDiagnosticoInfeccionAlIngreso()
    {
        $infeccion = false;

        if(isset($this->DiagnosticosIngreso[0])){
            $diagnosticos = collect($this->DiagnosticosIngreso);
            foreach($diagnosticos as $diagnostico)
            {
                if(($diagnostico['IdClasificacionDx']?? null)==2) //diagnostico de ingreso
                {
                    $diagnosticoIntra = Diagnostico::where('IdDiagnostico', $diagnostico['IdDiagnostico'])->where('Intrahospitalario', true)->first();
                    $infeccion = $diagnostico!=null;
                }
            }
        }
        return $infeccion;
    }

    Function HayDiagnosticosInfeccionAlEgreso()
    {
        $infeccion = false;

        if(isset($this->DiagnosticosIngreso[0]))
        {
            foreach($this->DiagnosticosIngreso as $diagnostico)
            {
                if(($diagnostico['IdClasificacionDx']?? null)!=3) //diagnostico de egreso
                {
                    $diagnosticoIntra = Diagnostico::where('IdDiagnostico', $diagnostico['IdDiagnostico'])->where('Intrahospitalario', true)->first();
                    $infeccion = $diagnostico!=null;
                }
            }
        }
        return $infeccion;
    }

    public function validarCamaDisponible()
    {
        $errors = null;

        if( $this->editMode && $this->mo_NroServiciosQuePasoElPaciente == 1)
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
