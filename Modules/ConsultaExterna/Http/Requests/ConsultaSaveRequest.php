<?php

namespace Modules\ConsultaExterna\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConsultaSaveRequest extends FormRequest
{
    public $atencion;
    /**
     *  Reglas de validación que se aplicaran al request
     * @return array
     */
    public function rules()
    {
        //get params FROM URL
        $this->atencion = $this->route('atencion');

        $rules = [
            'Anamnesis.MotivoConsulta' => 'required',
            'Anamnesis.TiempoEnfermedad' => 'required',
            'Anamnesis.Relato' => 'required',
            'Anamnesis.FuncionesBiologicas' => 'required',
            'EF.General' => 'required',
        ];

        $rulesGestantes = $this->rulesGestante();

        $rules = array_merge($rules, $rulesGestantes);

        return $rules;
    }

    public function rulesGestante()
    {
        $rules = [];
        $RegistraCondMat = $this->atencion->ServicioIngreso->RegistraCondicionMaterna;
        $EsGestante = $this->input('Gestante.IdCondicionMaterna') == 1;
        if($EsGestante) {
            $rule = $EsGestante ? 'required' : 'nullable';
            $rule_altura = $EsGestante && $RegistraCondMat ? 'required' : 'nullable';
            $rules = [
                'Gestante.AlturaUterina' => $rule_altura . '|regex:/^\d+(\.\d{1,2})?$/',
                'Gestante.IdCondicionMaterna' => $rule . '|integer',
                'Gestante.FechaUltimaMenstruacion' => $rule . '|date:Y-m-d',
                'Gestante.FechaProbableParto' => $rule . '|date:Y-m-d',
                'Gestante.FechaParto' => 'nullable|date:Y-m-d',
                'Gestante.EdadGestacionalSemanas' => $rule . '|integer|gte:0',
                'Gestante.EdadGestacionalDias' => $rule . '|integer|gte:0',
            ];
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $EdadGestacionalDias = $this->input('Gestante.EdadGestacionalDias');
            if ($EdadGestacionalDias && $EdadGestacionalDias > 6) {
                $validator->errors()->add('Gestante.EdadGestacionalDias', 'Pasado 6 días se debe ingresar en semanas');
            }
        });
    }
}
