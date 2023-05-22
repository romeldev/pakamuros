<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReporteCajeroProductoView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sqlsrv_sigh')->statement("
                        CREATE VIEW v_gestioncaja_productos AS
                        -- RELACION DE SERVICIOS
                        SELECT
                        RTRIM(LTRIM(dbo.FactCatalogoServicios.Codigo)) as Codigo,
                        dbo.FactCatalogoServicios.Nombre AS NombreProducto,
                        dbo.FacturacionServicioPagos.Cantidad,
                        dbo.FacturacionServicioPagos.Precio AS PrecioUnitario,
                        dbo.FacturacionServicioPagos.Total AS totalPorPagar,
                        dbo.CajaComprobantesPago.NroSerie,
                        dbo.CajaComprobantesPago.NroDocumento,
                        dbo.CajaComprobantesPago.RazonSocial,
                        dbo.CajaComprobantesPago.IdEstadoComprobante,
                        dbo.CajaComprobantesPago.Exoneraciones,
                        dbo.CajaComprobantesPago.idTurno,
                        dbo.CajaComprobantesPago.IdCajero,
                        dbo.Pacientes.NroHistoriaClinica,
                        dbo.CajaComprobantesPago.idCaja,
                        dbo.CajaCaja.Descripcion AS nombreCaja,
                        (select ApellidoPaterno + ' ' + ApellidoMaterno + ' '+ Nombres  from Empleados where IdEmpleado =FactOrdenServicioPagos.idUsuario ) as UsuarioDespacho,
                        dbo.CajaComprobantesPago.IdGestionCaja,
                        'SERVICIO' as TipoOrigen
                        FROM         dbo.CajaCaja INNER JOIN
                        dbo.CajaComprobantesPago ON dbo.CajaCaja.IdCaja = dbo.CajaComprobantesPago.idCaja INNER JOIN
                        dbo.FacturacionServicioPagos INNER JOIN
                        dbo.FactCatalogoServicios ON dbo.FacturacionServicioPagos.idProducto = dbo.FactCatalogoServicios.IdProducto INNER JOIN
                        dbo.FactOrdenServicioPagos ON dbo.FacturacionServicioPagos.idOrdenPago = dbo.FactOrdenServicioPagos.idOrdenPago ON
                        dbo.CajaComprobantesPago.IdComprobantePago = dbo.FactOrdenServicioPagos.idComprobantePago LEFT OUTER JOIN
                        dbo.Pacientes ON dbo.CajaComprobantesPago.IdPaciente = dbo.Pacientes.IdPaciente
                        UNION
                        -- RELACION FARMACIA
                        SELECT
                        RTRIM(LTRIM(dbo.FactCatalogoBienesInsumos.Codigo)) as Codigo,
                        dbo.FactCatalogoBienesInsumos.Nombre AS NombreProducto,
                        dbo.FacturacionBienesPagos.CantidadPagar AS cantidad,
                        dbo.FacturacionBienesPagos.PrecioVenta AS PrecioUnitario,
                        dbo.FacturacionBienesPagos.TotalPagar AS totalPorPagar,
                        dbo.CajaComprobantesPago.NroSerie,
                        dbo.CajaComprobantesPago.NroDocumento,
                        dbo.CajaComprobantesPago.RazonSocial,
                        dbo.CajaComprobantesPago.IdEstadoComprobante,
                        dbo.CajaComprobantesPago.Exoneraciones,
                        dbo.CajaComprobantesPago.idTurno,
                        dbo.CajaComprobantesPago.IdCajero,
                        dbo.Pacientes.NroHistoriaClinica,
                        dbo.CajaComprobantesPago.idCaja,
                        dbo.CajaCaja.Descripcion AS nombreCaja,
                        (select ApellidoPaterno + ' ' + ApellidoMaterno + ' '+ Nombres  from Empleados where IdEmpleado =FactOrdenesBienes.idUsuario ) as UsuarioDespacho,
                        dbo.CajaComprobantesPago.IdGestionCaja,
                        'FARMACIA' as TipoOrigen
                        FROM         dbo.FacturacionBienesPagos INNER JOIN
                        dbo.CajaCaja INNER JOIN
                        dbo.CajaComprobantesPago ON dbo.CajaCaja.IdCaja = dbo.CajaComprobantesPago.idCaja INNER JOIN
                        dbo.FactOrdenesBienes ON dbo.CajaComprobantesPago.IdComprobantePago = dbo.FactOrdenesBienes.idComprobantePago ON
                        dbo.FacturacionBienesPagos.IdOrden = dbo.FactOrdenesBienes.idOrden INNER JOIN
                        dbo.FactCatalogoBienesInsumos ON dbo.FacturacionBienesPagos.IdProducto = dbo.FactCatalogoBienesInsumos.IdProducto LEFT OUTER JOIN
                        dbo.Pacientes ON dbo.CajaComprobantesPago.IdPaciente = dbo.Pacientes.IdPaciente;
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sqlsrv_sigh')->statement("DROP VIEW v_gestioncaja_productos");
    }
}
