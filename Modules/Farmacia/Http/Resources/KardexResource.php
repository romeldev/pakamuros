<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KardexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'MovNumero'                 => $this->MovNumero,
            'MovTipo'                   => $this->MovTipo,
            'TipoConcepto'              => capitalize($this->Concepto->Concepto),
            'Origen'                    => capitalize($this->Origen->descripcion),
            'Destino'                   => capitalize($this->Destino->descripcion),
            'IdProducto'                => $this->IdProducto,
            'Lote'                      => $this->Lote,
            'FechaVencimiento'          => $this->FechaVencimiento,
            'IdTipoSalidaBienInsumo'    => $this->IdTipoSalidaBienInsumo,
            'RegistroSanitario'         => trim($this->RegistroSanitario),
            'DocumentoNumero'           => $this->DocumentoNumeroCab,
            'DocumentoAbr'              => trim($this->Documento->Abreviatura),
            'DocumentoTexto'            => implode('', [$this->DocumentoNumeroCab, ' (', trim($this->Documento->Abreviatura), ')']),
            'DocumentoNumeroOrigen'     => $this->OrigenNumeroNI,
            'DocumentoOrigenAbr'        => trim($this->DocumentoOrigen->Abreviatura),
            'DocumentoOrigenTexto'      => $this->OrigenNumeroNI > 0 ? implode('', [$this->OrigenNumeroNI, ' (', trim($this->DocumentoOrigen->Abreviatura), ')']) : null,
            'Item'                      => (int)$this->Item,
            'Cantidad'                  => (int)$this->Cantidad,
            'Precio'                    => (float)$this->Precio,
            'Total'                     => (float)$this->Total,
            'Codigo'                    => $this->Codigo,
            // 'Insumo'                    => $this->insumo,
            'IdEstadoMovimiento'        => $this->IdEstadoMovimiento,
            'EstadoColor'               => $this->IdEstadoMovimiento == 1 ? 'success' : 'error',
            'Estado'                    => $this->IdEstadoMovimiento == 1 ? 'Activo' : 'Anulado',
            'NroDoc'                    => $this->DocumentoNumeroCab,
            'Paciente'                  => capitalize($this->Paciente->NombreCompleto),
            'TipoOperacion'             => capitalize($this->TipoOperacion),
            'IdCuentaAtencion'          => $this->IdCuentaAtencion,
            'ServicioIngreso'           => capitalize($this->ServicioIngreso->Nombre),
            'Prescriptor'               => capitalize($this->MedicoPrescriptor->Empleado->NombreCompleto),
            'FechaCreacion'             => $this->FechaCreacion->format('d/m/Y H:i'),
        ];
    }
}
