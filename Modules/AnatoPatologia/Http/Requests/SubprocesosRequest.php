<?php

namespace Modules\AnatoPatologia\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubprocesosRequest extends FormRequest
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
        // $informe = ($model = $this->route('subproceso'))? $model->IdInforme: 'NULL';

        $rules = [
            // 'IdTipoSolicitud' => 'required|integer',
            'FechaRecepcion' => 'nullable|string',
            'EstadoPro' => 'nullable|integer',
            'IdUsuario' => 'nullable|integer',
            'detallesSub' => 'required|array', // Los detalles deben ser un array
        ];

        // Reglas condicionales según el tipo de informe
        $tipoSolicitud = $this->input('IdTipoSolicitud');

        if (in_array($tipoSolicitud, [1, 4])) {
            // Reglas para DetalleCervical
            $rules['detallesSub.Tejido'] = [
                'required',
                function ($attribute, $value, $fail) {
                    if ($value !== null && $value !== true) {
                        $fail('El campo ' . $attribute . ' solo puede ser null o true.');
                    }
                },
            ];
            $rules['detallesSub.Inclusion'] = [
                function ($attribute, $value, $fail) {
                    if ($value !== null && $value !== true) {
                        $fail('El campo ' . $attribute . ' solo puede ser null o true.');
                    }
                },
            ];
            $rules['detallesSub.Corte'] = [
                function ($attribute, $value, $fail) {
                    if ($value !== null && $value !== true) {
                        $fail('El campo ' . $attribute . ' solo puede ser null o true.');
                    }
                },
            ];
            $rules['detallesSub.Coloracion'] = [
                function ($attribute, $value, $fail) {
                    if ($value !== null && $value !== true) {
                        $fail('El campo ' . $attribute . ' solo puede ser null o true.');
                    }
                },
            ];
            
            $rules['detallesSub.Lamina'] = [
                function ($attribute, $value, $fail) {
                    if ($value !== null && $value !== true) {
                        $fail('El campo ' . $attribute . ' solo puede ser null o true.');
                    }
                },
            ];
        }

        if (in_array($tipoSolicitud, [2, 6])) {
            // Reglas para DetalleCervical
            $rules['detallesSub.Corte'] = [
                'required',
                function ($attribute, $value, $fail) {
                    if ($value !== null && $value !== true) {
                        $fail('El campo ' . $attribute . ' solo puede ser null o true.');
                    }
                },
            ];
            $rules['detallesSub.Coloracion'] = [
                function ($attribute, $value, $fail) {
                    if ($value !== null && $value !== true) {
                        $fail('El campo ' . $attribute . ' solo puede ser null o true.');
                    }
                },
            ];
            
            $rules['detallesSub.Lamina'] = [
                function ($attribute, $value, $fail) {
                    if ($value !== null && $value !== true) {
                        $fail('El campo ' . $attribute . ' solo puede ser null o true.');
                    }
                },
            ];
        }

        if (in_array($tipoSolicitud, [3, 5])) {
            // Reglas para DetalleCervical
            $rules['detallesSub.Coloracion'] = [
                'required',
                function ($attribute, $value, $fail) {
                    if ($value !== null && $value !== true ) {
                        $fail('El campo ' . $attribute . ' solo puede ser null o true.');
                    }
                },
            ];
            $rules['detallesSub.Prelectura'] = [
                function ($attribute, $value, $fail) {
                    if ($value !== null && $value !== true) {
                        $fail('El campo ' . $attribute . ' solo puede ser null o true.');
                    }
                },
            ];
            // Regla condicional para DescripcionPrelectura
            $rules['detallesSub.DescripcionPrelectura'] = 'nullable|required_if:detallesSub.Prelectura,true|min:6|max:100';

            $rules['detallesSub.Lamina'] = [
                function ($attribute, $value, $fail) {
                    if ($value !== null && $value !== true) {
                        $fail('El campo ' . $attribute . ' solo puede ser null o true.');
                    }
                },
            ];
        }

        return $rules;
    }

}
