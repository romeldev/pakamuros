<?php

namespace Modules\Common\Http\Resources;

use Modules\Common\Models\Testigo;
use Illuminate\Http\Resources\Json\JsonResource;


class ConsentimientoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $idstestigos = json_decode($this->testigo_id);
        $datatestigos = [];
        foreach ($idstestigos as $key => $i) {
            $id = $i;
            $testigo = Testigo::where('id', $id)->first();
            $datatestigos[] = array(
                'nombre'=> $testigo->Nombres,
                'apellidospaterno'=> $testigo->ApellidoPaterno,
                'apellidosmaterno'=> $testigo->ApellidoMaterno,
                'dni'=> $testigo->DNI

            );
        }
        return [
            'id' => $this->id,
            'observaciones' => $this->observaciones,
            'estado' => $this->estado,
            'img_huellaPaciente' => $this->img_huellaPaciente,
            'img_huellaEmpleado' => $this->img_huellaEmpleado,
            'img_huellaTestigo' => $this->img_huellaTestigo,
            'fecha_registro' => $this->fecha_registro,
            'paciente_id' => $this->paciente_id,
            'empleado_id' => $this->empleado_id,
            'testigo_id' => $datatestigos,

            'NroHistoria' => $this->paciente->NroHistoriaClinica ?? null,
            'ApellidosNombres' => $this->paciente->ApellidosNombres ?? null,
            'DniNroDocumento' => $this->paciente->NroDocumento ?? null,
            'ApellidoPaterno' => $this->testigo->ApellidoPaterno ?? null,
            'ApellidoMaterno' => $this->testigo->ApellidoMaterno ?? null,
            'Nombres' => $this->testigo->Nombres ?? null,
            'DNI' => $this->testigo->DNI ?? null,

        ];
    }
}
