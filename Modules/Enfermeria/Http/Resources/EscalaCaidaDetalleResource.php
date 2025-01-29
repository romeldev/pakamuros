<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EscalaCaidaDetalleResource extends JsonResource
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
            'IdEscalaCaida' => $this->IdEscalaCaida,

            'nombreDownton' =>$this->nombreDownton,
            'caidasPreviasDownton' =>$this->caidasPreviasDownton,
            'usoMedicamentosDownton' =>$this->usoMedicamentosDownton,
            'deficitSensorialDownton' =>$this->deficitSensorialDownton,
            'estadoMentalDownton' =>$this->estadoMentalDownton,
            'deambulacionDownton' =>$this->deambulacionDownton,
            'puntajeTotalDownton' =>$this->puntajeTotalDownton,
            'comentarioDownton' =>$this->comentarioDownton,

            'nombreNorton' =>$this->nombreNorton,
            'condicionFisicaNorton' => $this->condicionFisicaNorton,
            'estadoMentalNorton' => $this->estadoMentalNorton,
            'actividadNorton' => $this->actividadNorton,
            'movilidadNorton' => $this->movilidadNorton,
            'incontinenciaNorton' => $this->incontinenciaNorton,
            'puntajeTotalNorton' => $this->puntajeTotalNorton,
            'comentarioNorton' =>$this->comentarioNorton,

            'nombreHumpty' =>$this->nombreHumpty,
            'diagnosticoHumpty' => $this->diagnosticoHumpty,
            'deterioroCognitivoHumpty' => $this->deterioroCognitivoHumpty,
            'factoresAmbientalesHumpty' => $this->factoresAmbientalesHumpty,
            'cirugiaSedacionHumpty' => $this->cirugiaSedacionHumpty,
            'medicacionHumpty' => $this->medicacionHumpty,
            'puntajeTotalHumpty' => $this->puntajeTotalHumpty,
            'comentarioHumpty' =>$this->comentarioHumpty,

            'nombreBraden' =>$this->nombreBraden,
            'movilidadBraden' => $this->movilidadBraden,
            'actividadBraden' => $this->actividadBraden,
            'percepcionSensorialBraden' => $this->percepcionSensorialBraden,
            'humedadBraden' => $this->humedadBraden,
            'friccionCizaBraden' => $this->friccionCizaBraden,
            'nutricionBraden' => $this->nutricionBraden,
            'perfusionBraden' => $this->perfusionBraden,
            'puntajeTotalBraden' => $this->puntajeTotalBraden,
            'comentarioBraden' =>$this->comentarioBraden,
        ];


    }

}
