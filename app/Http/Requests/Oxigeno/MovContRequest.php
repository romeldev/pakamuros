<?php

namespace App\Http\Requests\Oxigeno;

use Illuminate\Foundation\Http\FormRequest;

class MovContRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $id_motivo   = $this->request->get('id_motivo');
        $tip_raz_soc = $this->request->get('tipo_razon_social');
        $rules = [
            'id_motivo'               => ['required'],
            'serie'                   => ['nullable'],
            'nro_documento'           => ['nullable'],
            'tipo_razon_social'       => ['nullable'],
            'id_atencion'             => ['nullable'],
            'id_paciente'             => ['nullable'],
            'id_dependencia'          => ['nullable'],
            'razon_social'            => ['required'],
            'id_servicio_origen'      => ['required'],
            'id_servicio_destino'     => ['required'],
            'id_empleado_registra'    => ['required'],
            'id_empleado_transporta'  => ['required'],
            'id_empleado_recepciona'  => ['nullable'],
            'fecha_traslado'          => ['required'],
            'hora_traslado'           => ['required'],
            'observacion'             => ['nullable'],
            'id_contenedores'         => ['array','min:1'],
        ];
        switch ($id_motivo) {
            case '1':
                $rules['id_atencion'] = ['required'];
                $rules['id_paciente'] = ['required'];
                break;
            case '2':
                if ($tip_raz_soc == 'PACIENTE_EXTERNO') {
                    $rules['serie']         = ['required'];
                    $rules['nro_documento'] = ['required'];
                } else {
                    $rules['id_atencion'] = ['required'];
                    $rules['id_paciente'] = ['required'];
                }
                break;
            case '3':
                $rules['id_dependencia'] = ['required'];
                break;
            case '4':
                $rules['razon_social'] = ['nullable'];
                break;
            default:
                $rules['razon_social'] = ['nullable'];
                break;
        }
        return $rules;
    }
    public function attributes()
    {
        return [
            'id_dependencia' => 'dependencia',
            'id_atencion' => 'N° cuenta',
            'id_paciente' => 'Paciente',
            'nro_documento' => 'correlativo',
            'id_contenedores' => 'contenedor',
        ];
    }
}
