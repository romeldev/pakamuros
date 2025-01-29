<?php

namespace Modules\Enfermeria\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EscalaCaidaRequest extends FormRequest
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
        $caida = ($model = $this->route('escalaCaida'))? $model->IdEscalaCaida: 'NULL';

        $rules = [

            // 'Descripcion' => 'required|string|min:10|max:30|unique:EnfEscala,Descripcion,' . $caida.',IdEscalaCaida',
            // 'Codigo' => 'required|string|min:2|max:4|unique:EnfEscala,Codigo,' . $caida.',IdEscalaCaida',
            'IdAtencion' => 'required|integer',
            'IdEscala' => 'required|integer',
            'IdUsuario' => 'nullable|integer',
            'FechaRegistro' => 'nullable',

            'DetallesCaidas' => 'required|array|min:1',

            'DetallesCaidas.*.nombreDownton' => 'nullable',
            'DetallesCaidas.*.caidasPreviasDownton' => 'nullable',
            'DetallesCaidas.*.usoMedicamentosDownton' => 'nullable|integer',
            'DetallesCaidas.*.deficitSensorialDownton' => 'nullable|integer',
            'DetallesCaidas.*.estadoMentalDownton' => 'nullable|integer',
            'DetallesCaidas.*.deambulacionDownton' => 'nullable|integer',
            'DetallesCaidas.*.puntajeTotalDownton' => 'nullable|integer',
            'DetallesCaidas.*.comentarioDownton' => 'nullable|string',

            'DetallesCaidas.*.nombreNorton' => 'nullable',
            'DetallesCaidas.*.condicionFisicaNorton' => 'nullable',
            'DetallesCaidas.*.estadoMentalNorton' => 'nullable|integer',
            'DetallesCaidas.*.actividadNorton' => 'nullable|integer',
            'DetallesCaidas.*.movilidadNorton' => 'nullable|integer',
            'DetallesCaidas.*.incontinenciaNorton' => 'nullable|integer',
            'DetallesCaidas.*.puntajeTotalNorton' => 'nullable|integer',
            'DetallesCaidas.*.comentarioNorton' => 'nullable|string',

            'DetallesCaidas.*.nombreHumpty' => 'nullable',
            'DetallesCaidas.*.diagnosticoHumpty' => 'nullable',
            'DetallesCaidas.*.deterioroCognitivoHumpty' => 'nullable|integer',
            'DetallesCaidas.*.factoresAmbientalesHumpty' => 'nullable|integer',
            'DetallesCaidas.*.cirugiaSedacionHumpty' => 'nullable|integer',
            'DetallesCaidas.*.medicacionHumpty' => 'nullable|integer',
            'DetallesCaidas.*.puntajeTotalHumpty' => 'nullable|integer',
            'DetallesCaidas.*.comentarioHumpty' => 'nullable|string',

            'DetallesCaidas.*.nombreBraden' => 'nullable',
            'DetallesCaidas.*.movilidadBraden' => 'nullable',
            'DetallesCaidas.*.actividadBraden' => 'nullable|integer',
            'DetallesCaidas.*.percepcionSensorialBraden' => 'nullable|integer',
            'DetallesCaidas.*.friccionCizaBraden' => 'nullable|integer',
            'DetallesCaidas.*.nutricionBraden' => 'nullable|integer',
            'DetallesCaidas.*.perfusionBraden' => 'nullable|integer',
            'DetallesCaidas.*.puntajeTotalBraden' => 'nullable|integer',
            'DetallesCaidas.*.comentarioBraden' => 'nullable|string',
        ];

        return $rules;
    }
}
