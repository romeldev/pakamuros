<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;

class EstanciaFactProducto extends ModelSIGH {

    protected $fillable = [
        "IdEstancia",
        "IdFacturacionProducto",
        "IdProducto",
        "FechaOrden",
        "IdPuntoCarga",
        "NroDcto",
        "Codigo",
        "NombreProducto",
        "CantidadPagar",
        "PrecioUnitario",
        "TotalPagar",
        "CantidadSIS",
        "PrecioSIS",
        "ImporteSIS",
        "CantidadSOAT",
        "PrecioSOAT",
        "ImporteSOAT",
        "EsConvenio",
        "CantidadConv",
        "PrecioConv",
        "ImporteConv",
        "ImporteEXO",
        "Cantidad",
        "TotalPorPagar",
        "CantidadDevuelta",
        "IdEstadoFacturacion",
        "DocReembolso",
        "IdServicioInternamiento",
        "NombreServicio",
        "IdAtencion",
        "IdOrden",
        "IdUsuarioAutorizaSeguro",
        "FechaAutorizaSeguro",
        "IdUsuarioAutorizaPendiente",
        "FechaAutorizaPendiente",
        "IdUsuarioAutorizaDevolucion",
        "FechaAutorizaDevolucion",
        "IdComprobantePago",
        "NroComprobante",
        "IdComprobantePagoDevolucion",
        "IdTipoFinanciamiento",
        "IdFuenteFinanciamiento",
        "Descripcion",
        "MovNumero",
        "MovTipo",
        "IdTipoConceptoFarmacia",
        "idServicioDeEstancia",
        "ServicioDeEstancia",
        "NroDocumento",
        "ImporteEnBoleta",
        "ComoSeTrabajaEnEstadoCuenta",
        "IdOrdenPago",
        "FechaDespacho",
        "CantidadEstancia",
        "PrecioEstancia",
    ];

    protected $attributres = [
        "PrecioEstancia" => 10,
    ];
}
