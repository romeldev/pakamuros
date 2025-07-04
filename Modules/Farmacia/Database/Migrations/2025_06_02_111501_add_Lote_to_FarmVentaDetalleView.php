<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddLoteToFarmVentaDetalleView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("ALTER VIEW FarmVentaDetalleView AS
        SELECT MovDet.MovNumero, MovDet.MovTipo, MovDet.Item, MovDet.Lote, MovDet.FechaVencimiento, MovDet.Cantidad, MovDet.Precio,  MovDet.PrecioSaldo,
        MovDet.Total, MovDet.RegistroSanitario, MovDet.DocumentoNumero as DocumentoNumeroDet, MovDet.idProducto, MovDet.IdTipoSalidaBienInsumo,
        Bien.Codigo, Bien.Nombre, OrdenBien.idOrden,
        Mov.idEstadoMovimiento, Mov.idAlmacenOrigen, Mov.idAlmacenDestino, Mov.fechaCreacion, Mov.DocumentoNumero,
        Venta.idCuentaAtencion, Venta.idTipoFinanciamiento, Venta.idReceta, Venta.idPreventa, Venta.idPaciente, Venta.idPrescriptor, Venta.idTipoReceta, Venta.idDiagnostico,
        Venta.IdServicioPaciente, Venta.idFuenteFinanciamiento,
        OrdenBien.idComprobantePago
        FROM
        farmMovimientoDetalle AS MovDet
        INNER JOIN FactCatalogoBienesInsumos AS  Bien ON MovDet.idProducto = Bien.IdProducto
        INNER JOIN farmMovimiento AS Mov ON MovDet.MovNumero = Mov.MovNumero AND MovDet.MovTipo = Mov.MovTipo
        LEFT JOIN farmMovimientoVentas AS Venta ON Mov.MovNumero = Venta.movNumero AND Mov.MovTipo = Venta.movTipo
        LEFT JOIN farmMovimientoVentasDetalle AS VentaDet
							ON MovDet.MovNumero = VentaDet.MovNumero AND MovDet.MovTipo = VentaDet.MovTipo
							AND  MovDet.idProducto = VentaDet.idProducto
							AND MovDet.FechaVencimiento = VentaDet.FechaVencimiento
							AND MovDet.Lote = VentaDet.Lote COLLATE Latin1_General_CI_AS
							AND MovDet.RegistroSanitario = VentaDet.RegistroSanitario  COLLATE Latin1_General_CI_AS
        LEFT JOIN FactOrdenesBienes AS OrdenBien ON  MovDet.MovNumero = OrdenBien.MovNumero AND MovDet.MovTipo = OrdenBien.MovTipo
        LEFT JOIN CajaComprobantesPago AS Comprobante ON OrdenBien.idComprobantePago = Comprobante.IdComprobantePago
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement("ALTER VIEW FarmVentaDetalleView AS
        SELECT MovDet.MovNumero, MovDet.MovTipo, MovDet.Item, MovDet.Lote, MovDet.FechaVencimiento, MovDet.Cantidad, MovDet.Precio,
        MovDet.Total, MovDet.RegistroSanitario, MovDet.DocumentoNumero as DocumentoNumeroDet, MovDet.idProducto, MovDet.IdTipoSalidaBienInsumo,
        Bien.Codigo, Bien.Nombre, OrdenBien.idOrden,
        Mov.idEstadoMovimiento, Mov.idAlmacenOrigen, Mov.idAlmacenDestino, Mov.fechaCreacion, Mov.DocumentoNumero,
        Venta.idCuentaAtencion, Venta.idTipoFinanciamiento, Venta.idReceta, Venta.idPreventa, Venta.idPaciente, Venta.idPrescriptor, Venta.idTipoReceta, Venta.idDiagnostico,
        Venta.IdServicioPaciente, Venta.idFuenteFinanciamiento,
        OrdenBien.idComprobantePago
        FROM
        farmMovimientoDetalle AS MovDet
        INNER JOIN FactCatalogoBienesInsumos AS  Bien ON MovDet.idProducto = Bien.IdProducto
        INNER JOIN farmMovimiento AS Mov ON MovDet.MovNumero = Mov.MovNumero AND MovDet.MovTipo = Mov.MovTipo
        LEFT JOIN farmMovimientoVentas AS Venta ON Mov.MovNumero = Venta.movNumero AND Mov.MovTipo = Venta.movTipo
        LEFT JOIN farmMovimientoVentasDetalle AS VentaDet ON MovDet.MovNumero = VentaDet.MovNumero AND MovDet.MovTipo = VentaDet.MovTipo AND  MovDet.idProducto = VentaDet.idProducto
        LEFT JOIN FactOrdenesBienes AS OrdenBien ON  MovDet.MovNumero = OrdenBien.MovNumero AND MovDet.MovTipo = OrdenBien.MovTipo
        LEFT JOIN CajaComprobantesPago AS Comprobante ON OrdenBien.idComprobantePago = Comprobante.IdComprobantePago
        ");
    }
}
