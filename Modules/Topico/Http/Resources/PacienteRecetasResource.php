<?php

namespace Modules\Topico\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class PacienteRecetasResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'IdReceta' => $this->idReceta,
            'IdCuenta' => $this->idCuentaAtencion,
            'IdServicio' => $this->idServicioReceta,
            'IdMedico' => $this->idMedicoReceta,
            'IdPuntoCarga' => $this->IdPuntoCarga,
            // 'Fecha' => $this->FechaReceta,
            'Fecha'   => $this->FechaReceta ? $this->FechaReceta->format('d/m/Y H:i') : null,
            'PuntoCarga' => $this->PuntoCarga,
            'Detalles' => $this->whenLoaded('detalles', function() {
                return $this->detalles->map(function($detalle) {
                    $esFarmacia = $this->IdPuntoCarga == 5;
                    
                    // Obtener código y nombre del producto
                    $codigo = $esFarmacia 
                        ? ($detalle->item->Codigo ?? '')
                        : ($detalle->item->Codigo ?? '');
                        
                    $nombre = $esFarmacia
                        ? ($detalle->item->Nombre ?? 'Sin nombre')
                        : ($detalle->item->Nombre ?? 'Sin nombre');
                    
                    // Concatenar código y nombre con formato
                    $nombreCompleto = trim($codigo) 
                        ? $codigo . ' - ' . $nombre 
                        : $nombre;
                    return [
                        'IdProducto' => $detalle->idItem,
                        'IdItem' => $detalle->idItem,
                        'Cantidad' => $detalle->CantidadPedida,
                        'Precio' => $detalle->Precio,
                        'Total' => $detalle->Total,
                        'IdDiagnostico' => $detalle->idDiagnostico,
                        'Dx' => $detalle->diagnostico->CodigoCIE10,
                        'NombreDx' => $detalle->diagnostico->Descripcion,
                        'Nombre' => $nombreCompleto,
                    ];
                });
            }),
            // ... otros campos necesarios
        ];
    }
}