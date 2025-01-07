<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateFarmMovDetalladoWithCabView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("
        CREATE VIEW FarmMovDetalladoWithCabView AS
            SELECT m.MovNumero, m.MovTipo, m.idAlmacenOrigen AS IdAlmacenOrigen, m.idAlmacenDestino as IdAlmacenDestino, m.idTipoConcepto as IdTipoConcepto,
			m.DocumentoIdtipo, m.DocumentoNumero AS DocumentoNumeroCab, m.Observaciones, m.Total AS TotalCab, m.idMotivoAnulacion as IdMotivoAnulacion,
			m.fechaAnulacion as FechaAnulacion, m.idUsuarioAnulacion as IdUsuarioAnulacion, m.fechaCreacion as FechaCreacion, m.idUsuario as IdUsuario, m.idEstadoMovimiento as IdEstadoMovimiento,
            --DUPLICADOS
            COALESCE(mv.idPrescriptor, mp.idPrescriptor) AS IdMedicoPrescriptor,
            COALESCE(mv.idDiagnostico, mp.idDiagnostico) AS IdDiagnostico,
            COALESCE(mv.idPaciente, mp.idPaciente, mni.idPaciente) AS IdPaciente,
            COALESCE(mv.FechaHoraPrescribe, mp.FechaHoraPrescribe) AS FechaHoraPrescribe,
            COALESCE(mv.idCuentaAtencion, mni.idCuentaAtencion) AS IdCuentaAtencion,
            COALESCE(mv.idFuenteFinanciamiento, mni.idFuenteFinanciamiento) AS IdFuenteFinanciamiento,
            --VENTA
            mv.tipoVenta as TipoVenta, MV.idPreVenta as IdPreVenta, mv.idTipoFinanciamiento as IdTipoFinanciamientoV, mv.idTipoReceta as IdTipoRecetaV,
            mv.IdServicioPaciente AS IdServicioPacienteV, mv.IdPaquete AS IdPaqueteV, mv.idReceta AS IdRecetaV,
            --NOTA INGRESO
            mni.DocumentoFechaRecepcion as DocumentoFechaRecepcionNI, mni.OrigenIdTipo AS OrigenIdTipoNI, mni.OrigenNumero AS OrigenNumeroNI,
			mni.OrigenFecha AS OrigenFechaNI, mni.idProveedor AS IdProveedorNI, mni.idTipoCompra as IdTipoCompraNI, mni.idTipoProceso as IdTipoProcesoNI,
			mni.NumeroProceso NumeroProcesoNI, mni.idComprobantePago AS IdComprobantePagoNI, mni.FechaModificacion AS FechaModificacionNI, mni.idUsuarioModifica as IdUsuarioModificaNI,
            --PROGRAMA
            mp.idCoordinador AS IdCoordinadorP, mp.idComponente as IdComponenteP, mp.idSubComponente AS IdSubComponenteP,
			--ATENCION
			a.IdServicioIngreso, a.IdMedicoIngreso, a.IdEspecialidadMedico, a.IdMedicoEgreso,
            --DETALLE
            md.idProducto as IdProducto, md.Lote, md.FechaVencimiento, md.IdTipoSalidaBienInsumo, md.Item, md.Cantidad, md.Precio, md.Total, md.RegistroSanitario, md.DocumentoNumero,
            --PRODUCTO
            c.Codigo, c.Nombre AS Insumo
            FROM farmMovimientoDetalle AS md
            INNER JOIN farmMovimiento AS  m ON (md.MovTipo = m.MovTipo AND md.MovNumero = m.MovNumero)
            INNER JOIN FactCatalogoBienesInsumos AS c ON md.idProducto = c.IdProducto
            LEFT JOIN farmMovimientoVentas AS mv ON (m.MovTipo = mv.MovTipo AND m.MovNumero = mv.MovNumero)
            LEFT JOIN farmMovimientoNotaIngreso AS mni ON (m.MovTipo = mni.MovTipo AND m.MovNumero = mni.MovNumero)
            LEFT JOIN farmMovimientoProgramas AS mp ON (m.MovTipo = mp.MovTipo AND m.MovNumero = mp.MovNumero)
			LEFT JOIN Atenciones AS a ON (COALESCE(mv.idCuentaAtencion, mni.idCuentaAtencion) = a.IdCuentaAtencion);
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement("DROP VIEW FarmMovDetalladoWithCabView");
    }
}
