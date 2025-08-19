<?php

namespace Modules\Emergencia\Http\Requests;

use App\SIGH\Models\Common\Autogenerado;
use App\SIGH\Models\Common\GeneradorNroHistoriaClinica;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Parametro;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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

        // $regName = '/^([a-zA-Z\u00F1]+\s)*[a-zA-Z\u00F1]+$/';
        // $regName = '/^([a-zA-Z\u00D1\u00F1]+\s)*[a-zA-Z\u00D1\u00F1]+$/'; // ñ Ñ
        // $regName = '/^([a-zA-Z\u00D1\u00F1]+\s)*[a-zA-Z\u00D1\u00F1]+$/';

        // $regName = '/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/';
        $regName = '/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/';


        $rules = [
            'IdTipoNumeracion' => 'required',
            'FechaNacimiento' => 'required|date|before_or_equal:today',
            'Email' => 'nullable|email',

            'FactorRh' => 'nullable|in:-,+',
            'GrupoSanguineo' => 'nullable|in:A,B,AB,O',
            'Telefono' => [
                Rule::requiredIf(function () {
                    return request('TieneTelefono') === true && request('EsConsultaExterna') === true;
                }),
            ]
        ];

        if($this->IdTipoNumeracion==sghTipoNumeracionDeNroHistoria_sghHistoriaDefinitivaManual){
            $rules['NroHistoriaClinica'] = 'required_if:IdTipoNumeracion,2';
        }

        if($this->EsConsultaExterna){
            $rules['Religion'] = 'required';
            $rules['IdEstadoCivil'] = 'required';
            $rules['IdGradoInstruccion'] = 'required';
            $rules['IdTipoOcupacion'] = 'required';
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

                if($this->IdDocIdentidad==1) $rules['NroDocumento'][] = 'digits:8';

                $rules['NroDocumento'][] = "unique:sigh.Pacientes,NroDocumento,$IdPaciente,IdPaciente,IdDocIdentidad,$this->IdDocIdentidad";
            }

            $rules['ApellidoPaterno'] = 'required|regex:'.$regName;
            $rules['ApellidoMaterno'] = 'required|regex:'.$regName;
            $rules['PrimerNombre'] = 'required|regex:'.$regName;
            $rules['SegundoNombre'] = 'nullable|regex:'.$regName;
            $rules['TercerNombre'] = 'nullable|regex:'.$regName;

            $rules['IdTipoSexo'] = 'required';
            $rules['IdEtnia'] = 'required';
            $rules['IdIdioma'] = 'required';
            if($this->email) $rules['Email'] = 'required|email';

            $edad = $this->FechaNacimiento? Carbon::parse($this->FechaNacimiento)->age: 0;

            if( ($edad < 18 && $this->IdDocIdentidad != "10") || ($this->IdDocIdentidad == "8" || $this->IdDocIdentidad == "9")) {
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

                // if( $error = $this->fullnameUnique() ) {
                //     $validator->errors()->add('PrimerNombre', $error);
                // }
            });
        }
    }

    public function fullnameUnique()
    {
        $query = Paciente::query();
        // dd($this->only([
        //     'ApellidoPaterno',
        //     'ApellidoMaterno',
        //     'PrimerNombre',
        //     'SegundoNombre',
        //     'TerceroNombre',
        // ]));
        $this->ApellidoPaterno && $query->where('ApellidoPaterno', $this->ApellidoPaterno);
        $this->ApellidoMaterno && $query->where('ApellidoMaterno', $this->ApellidoMaterno);
        $this->PrimerNombre && $query->where('PrimerNombre', $this->PrimerNombre);
        $this->SegundoNombre && $query->where('SegundoNombre', $this->SegundoNombre);
        $this->TerceroNombre && $query->where('TerceroNombre', $this->TerceroNombre);
        $paciente = $query->first();

        if($paciente) {
            return "Ya existe un paciente con los mismos nombres y apellidos HC: ".$paciente->NroHistoriaClinica;
        }else {
            return null;
        }
    }

    public function historiaUnica() {
        // Siempre devolvemos un array (vacío si no hay errores)
        $errors = [];

        $tiposValidos = [
            sghTipoNumeracionDeNroHistoria_sghHistoriaDefinitivaManual,
            sghTipoNumeracionDeNroHistoria_sghHistoriaDefinitivaAutomatica,
            sghTipoNumeracionDeNroHistoria_sghHistoriaDefinitivaReciclada
        ];

        if (!in_array($this->IdTipoNumeracion, $tiposValidos, true)) {
            return $errors;
        }

        // Si ya existe NroHistoriaClinica (por ejemplo al actualizar), lo usamos.
        // Solo generamos uno nuevo si está vacío o si se ha cambiado explícitamente el tipo.
        $NroHistoriaClinica = trim((string) ($this->NroHistoriaClinica ?? ''));

        // Opcional: si quieres regenerar solo cuando cambia el tipo, descomenta:
        // if ($this->exists) {
        //     $oldTipo = $this->getOriginal('IdTipoNumeracion');
        //     if ($oldTipo != $this->IdTipoNumeracion) {
        //         $NroHistoriaClinica = '';
        //     }
        // }

        if ($NroHistoriaClinica === '') {
            $NroHistoriaClinica = GeneradorNroHistoriaClinica::nextNumero($this->IdTipoNumeracion);
            if (empty($NroHistoriaClinica)) {
                $errors['NroHistoriaClinica'] = 'No se pudo generar el número de historia clínica';
                return $errors;
            }
        }

        $IdPaciente = $this->IdPaciente;

        $pacienteExiste = Paciente::select('IdPaciente', 'ApellidoPaterno', 'ApellidoMaterno', 'PrimerNombre')
            ->whereIn('IdTipoNumeracion', [1,2,3])
            ->where('NroHistoriaClinica', $NroHistoriaClinica)
            ->where('IdPaciente', '<>', $IdPaciente)
            ->first();

        if ($pacienteExiste) {
            $nombres = array_filter([
                $pacienteExiste->ApellidoPaterno,
                $pacienteExiste->ApellidoMaterno,
                $pacienteExiste->PrimerNombre,
            ]);
            $nombrePaciente = trim(implode(' ', $nombres));
            $errors['NroHistoriaClinica'] = "Existe un paciente con el mismo número de historia clínica: {$pacienteExiste->IdPaciente} {$nombrePaciente}";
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
