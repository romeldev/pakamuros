<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\SIGHModels\Common\Autogenerado;
use App\SIGH\SIGHModels\Common\GeneradorNroHistoriaClinica;
use App\SIGH\SIGHModels\Common\Paciente;
use App\SIGH\SIGHModels\Common\Parametro;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use sghTipoNumeracionDeNroHistoria;

class PacienteRequest extends FormRequest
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
        $exigeDNI = Parametro::select(287);
        $exigeCentroPoblado = Parametro::select(282);

        $rules = [
            'IdTipoNumeracion' => 'required',
            'FechaNacimiento' => 'required|date',
        ];

        if($this->IdTipoNumeracion==sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual){
            $rules['NroHistoriaClinica'] = 'required_if:IdTipoNumeracion,2';
        }

        // if($this->FechaCreacion) $rules['FechaCreacion'] = ['date', 'before_or_equal:now'];

        if( !$this->nn ) {

            if($exigeCentroPoblado=='S') {
                $rules['IdCentroPobladoDomicilio'][] = 'required';
            }

            if($exigeDNI=='S') {
                $rules['NroDocumento'][] = 'required';
            }

            if($this->IdDocIdentidad){
                $IdPaciente = $this->IdPaciente?? 'NULL';
                if($this->IdDocIdentidad==1){
                    $rules['NroDocumento'][] = 'digits:8';
                    $rules['NroDocumento'][] = "unique:sigh.Pacientes,NroDocumento,$IdPaciente,IdPaciente,IdDocIdentidad,$this->IdDocIdentidad";
                }else {
                    $rules['NroDocumento'][] = "unique:sigh.Pacientes,NroDocumento,$IdPaciente,IdPaciente,IdDocIdentidad,$this->IdDocIdentidad";
                }
            }

            $rules['ApellidoPaterno'] = 'required|alpha';
            $rules['ApellidoMaterno'] = 'required|alpha';
            $rules['PrimerNombre'] = 'required|alpha';
            $rules['IdTipoSexo'] = 'required';
            $rules['IdEtnia'] = 'required';
            $rules['IdIdioma'] = 'required';
            if($this->email) $rules['Email'] = 'required|email';

            $edad = $this->FechaNacimiento? Carbon::parse($this->FechaNacimiento)->age: 0;
            if( $edad < 18 && $this->IdDocIdentidad != "10" && ($this->IdDocIdentidad == "8" || $this->IdDocIdentidad == "9")) {
                $rules['madreTipoDocumento'] = ['required'];
                if( $this->madreTipoDocumento==1 ){
                    $rules['madreDocumento'] = ['required', 'digits:8'];
                }else {
                    $rules['madreDocumento'] = ['required'];
                }
                $rules['madreApellidoPaterno'] = ['required'];
                $rules['madreApellidoMaterno'] = ['required'];
                $rules['madrePrimerNombre'] = ['required'];
            }

        }else {
            $rules['IdTipoSexo'] = 'required';
        }

        if($this['padreTipoDocumento'] && $this['padreTipoDocumento']!=0){

            if( $this['padreTipoDocumento']==1 ){
                $rules['padreDocumento'] = ['required', 'digits:8'];
            }else {
                $rules['padreDocumento'] = ['required'];
            }

            $rules['padreApellidoPaterno'] = ['required'];
            $rules['padreApellidoMaterno'] = ['required'];
            $rules['padrePrimerNombre'] = ['required'];
            // $rules['padreSegundoNombre'] = ['required'];
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                if( $errors = $this->autogeneradoUnico() ){
                    foreach($errors as $key => $message) $validator->errors()->add($key, $message);
                }

                if( $errors = $this->historiaUnica() ){
                    foreach($errors as $key => $message) $validator->errors()->add($key, $message);
                }

            });
        }
    }

    public function historiaUnica() {
        $errors = null;
        if( in_array($this->IdTipoNumeracion, [sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada])) {
            // rsPacientes = mo_AdminAdmision.PacientesObtenerConElMismoNroHistoriaDefinitiva(oDOPaciente)

            $NroHistoriaClinica = GeneradorNroHistoriaClinica::nextNumero($this->IdTipoNumeracion);

            $IdPaciente = $this->IdPaciente;

            $pacienteExiste = Paciente::whereIn('IdTipoNumeracion', [1,2,3])
                ->where('NroHistoriaClinica', $NroHistoriaClinica)
                ->where('IdPaciente', '<>', $IdPaciente)
                ->first();

            if($pacienteExiste) {
                $nombrePaciente = implode(" ", [
                    $pacienteExiste->IdPaciente,
                    $pacienteExiste->ApellidoPaterno,
                    $pacienteExiste->ApellidoMaterno,
                    $pacienteExiste->PrimerNombre,
                ]);

                $errors['NroHistoriaClinica'] = "Existe un paciente con el mismo numero de historia clinica: $nombrePaciente";
            }

            return $errors;
        }

        return $errors;
    }

    public function autogeneradoUnico()
    {
        $errors = null;

        $autogenerado = Autogenerado::make(
            $this->ApellidoPaterno,
            $this->ApellidoMaterno,
            $this->PrimerNombre,
            $this->SegundoNombre?? "",
            $this->IdTipoSexo,
            $this->FechaNacimiento,
        );

        $pacientExiste = Paciente::where('Autogenerado', $autogenerado)
            ->where('IdPaciente', '<>', $this->IdPaciente)
            ->first();

        if($pacientExiste) {
            $hc = $pacientExiste->NroHistoriaClinica;
            $errors['autogenerado'] = "Existe un paciente con el mismo numero autogenerado HC: $hc";
        }
        return $errors;
    }
}
