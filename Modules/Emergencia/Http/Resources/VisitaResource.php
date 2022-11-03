<?php

namespace Modules\Emergencia\Http\Resources;

use App\SIGH\SIGHModels\Enfermeria\catalogoVariable;
use Illuminate\Http\Resources\Json\JsonResource;

class VisitaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdVisita' => $this->IdVisita,
            'IdCuenta' => $this->IdCuentaAtencion,
            'Fecha' => $this->FechaHoraVisita,
            'IdServicio' => $this->IdServicio,
            'Observaciones' => $this->Observaciones,
            'IdCama' => $this->IdCama,
            'IdEmpleado' => $this->IdEmpleadoEnfermera,
            'IngresoValorizacion' => $this->IngresoValorizacion,

            // RELACIONES
            'Servicio' => $this->servicio->Nombre,
            'Empleado' => $this->empleado->ApellidosNombres,
            'Cama' => $this->Cama->Codigo,
            // 'ValoresCombo' => $this->ValoresCombo,
            // 'Variables' => $this->Variables,
            // 'Variables' => $this->variables->mapWithKeys(function($variable) {
            //     return [$variable->IdVariable => $variable];
            // })
            'Variables' => $this->getVariablesObject($this->variables, $this->valoresCombo)
        ];
    }

    public function getVariablesObject($variables, $valoresCombo)
    {
        return $variables->mapWithKeys(function($variable) use($valoresCombo) {

            $valor = null;

            switch($variable->catalogoVariable->Tipo)
            {
                case CatalogoVariable::TIPO_CHECK:
                    $valor = (bool) $variable->VariableDato;
                    break;
                case CatalogoVariable::TIPO_COMBO:
                    $valor = (int) $variable->VariableDato;
                    break;
                case CatalogoVariable::TIPO_DOUBLE:
                    $valor = $variable->VariableDato;
                    break;
                case CatalogoVariable::TIPO_ENTERO:
                    $valor = (int) $variable->VariableDato;
                    break;
                case CatalogoVariable::TIPO_MULTIPLE:
                    $valor = $this->getValoresCombo($variable->IdVariable, $valoresCombo);
                    break;
                case CatalogoVariable::TIPO_TEXTO:
                    $valor = $variable->VariableDato;
                    break;
            }


            return ['var-'.$variable->IdVariable => $valor];
        });
    }

    public function getValoresCombo($IdVariable, $valoresCombo)
    {
        $valores = $valoresCombo->where('IdVariable', $IdVariable);
        if($valores->count()){
            return $valores->pluck('IdValorCombo');
        }
        return [];
    }
}
