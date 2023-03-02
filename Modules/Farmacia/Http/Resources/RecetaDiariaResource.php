<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RecetaDiariaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {$tipoOperacion = $this->tipoOperacion ? ($this->tipoOperacion == 'D' ? 'DIRECTA' : ($this->tipoOperacion == 'P' ? 'PREVENTA' : $this->tipoOperacion)) : NULL;
        $RestadoColor = 'error';
        switch ($this->RidEstado) {
            case 0:
                $RestadoColor = 'error';
                break;
            case 1:
                $RestadoColor = 'primary';
                break;
            default:
            $RestadoColor = 'success';
                break;
        }
        return [
            'idReceta'  => $this->idRecetaRaw,
            'movNumero'  => $this->movNumero,
            'DocumentoNumero'  => $this->nroDoc,
            'fechaRegReceta'  => dateformat($this->FechaReceta, 'd-m-Y H:i'),
            'fechaRegDespacho'  => dateformat($this->fechaCreacion, 'd-m-Y H:i'),
            'pacienteName' => $this->paciente,
            'telefono' => $this->Telefono,
            'idAtencion'  => $this->idCuentaAtencionCust,
            'tipoOperacion'   => $tipoOperacion,
            'tipoConcepto'  => $this->tipoConcepto,
            'origen' => $this->origen,
            'prescriptor' => $this->prescriptor,
            'dispensador' => $this->dispensador,
            'servicioIngreso' => $this->servicioIngreso,
            'tipoServicioText' => $this->TipoServicioText,
            'tipoServicioColor' => $this->TipoServicioColor,
            'estado' => ['nombre' => $this->REstado, 'color' => $RestadoColor],
            'estadoText' => $this->REstado,
            'fuenteFinanciamiento' => $this->fuenteFinanciamiento,
        ];
    }
}
