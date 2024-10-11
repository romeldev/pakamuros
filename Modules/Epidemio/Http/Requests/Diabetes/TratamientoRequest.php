<?php

namespace Modules\Epidemio\Http\Requests\Diabetes;

use Illuminate\Foundation\Http\FormRequest;

class TratamientoRequest extends FormRequest
{
    public function rules()
    {
        $rules = [
            'TratamientoNoMed'    => 'required',
            'Metforminav'    => 'nullable',
            'Sulfolinurea'    => 'nullable',
            'InhibidoresDPP4'    => 'nullable',
            'InsulinaHuman'    => 'nullable',
            'InsulinaAnalogas'    => 'nullable',
            'Glargina100'    => 'nullable',
            'Glargina300'    => 'nullable',
            'Lyspro'    => 'nullable',
            'Glusilina'    => 'nullable',
            'Aspart'    => 'nullable',
            'Deglude'    => 'nullable',
            'Glitazonas'    => 'nullable',
            'Glifozinas'    => 'nullable',
            'Agonistas'    => 'nullable',
            'OtroTratamiento'    => 'nullable',
            'TiempoAnios'    => 'required',
            'TiempoMeses'    => 'required',
            'Educacion'    => 'required',
            'IdIndicador'    => 'required',
        ];
        return $rules;
    }

    public function attributes()
    {
        return [
            'TratamientoNoMed'    => 'Tipo de tratamiento',
            'Metforminav'    => 'Metformina',
            'Sulfolinurea'    => 'Sulfolinurea',
            'InhibidoresDPP4'    => 'Inhibidores DPP4',
            'InsulinaHuman'    => 'Insulina Humana',
            'InsulinaAnalogas'    => 'Insulina Análogas',
            'Glargina100'    => 'Glargina 100',
            'Glargina300'    => 'Glargina 300',
            'Lyspro'    => 'Lyspro',
            'Glusilina'    => 'Glusilina',
            'Aspart'    => 'Aspart',
            'Deglude'    => 'Deglude',
            'Glitazonas'    => 'Glitazonas',
            'Glifozinas'    => 'Glifozinas',
            'Agonistas'    => 'Agonistas',
            'OtroTratamiento'    => 'Otro Tratamiento',
            'TiempoAnios'    => 'Tiempo en Años',
            'TiempoMeses'    => 'Tiempo en Meses',
            'Educacion'    => 'Educación',
            'IdIndicador'    => 'Id Indicador',
        ];
    }
}
