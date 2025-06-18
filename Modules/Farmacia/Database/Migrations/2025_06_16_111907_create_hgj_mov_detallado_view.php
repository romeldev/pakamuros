<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateHgjMovDetalladoView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("
        CREATE VIEW HGJMovDetalladoView AS
        SELECT
                    MD.MovNumero,
                    MD.MovTipo,
                    MD.idProducto as IdProducto,
                    MD.Lote,
                    MD.FechaVencimiento,
                    MD.IdTipoSalidaBienInsumo,
                    MD.Item,
                    MD.Cantidad,
                    MD.Precio,
                    MD.Total,
                    MD.RegistroSanitario,
                    MD.DocumentoNumero,
                    MD.PrecioSaldo,
                    TC.Concepto as TipoConcepto,
                    INS.Codigo , INS.Nombre as Insumo,
                    FM.idEstadoMovimiento as IdEstadoMovimiento,
                    FM.idTipoConcepto as IdTipoConcepto,
                    FM.DocumentoNumero AS NroDoc,
                    PREV.IdFactDocIdent,
                    PREV.DocIdentidadExt,
                    PREV.PacienteExt,
                    CASE WHEN PV.ApellidoPaterno IS NOT NULL THEN
                                CONCAT(PV.ApellidoPaterno, ' ',PV.ApellidoMaterno, ' ',PV.PrimerNombre, ' ', PV.SegundoNombre)
                        WHEN PNI.ApellidoPaterno IS NOT NULL THEN
                                CONCAT(PNI.ApellidoPaterno, ' ',PNI.ApellidoMaterno, ' ',PNI.PrimerNombre, ' ', PNI.SegundoNombre)
                        WHEN PMP.ApellidoPaterno IS NOT NULL THEN
                                CONCAT(PMP.ApellidoPaterno, ' ',PMP.ApellidoMaterno, ' ',PMP.PrimerNombre, ' ', PMP.SegundoNombre)
                    END AS Paciente,
                    CASE WHEN [FMNI].idTipoCompra IS NOT NULL THEN
                                TCNI.descripcion
                        WHEN [FMV].tipoVenta IS NOT NULL THEN
                                [FMV].tipoVenta
                    END AS TipoOperacion,
                    CASE WHEN [FMNI].idCuentaAtencion IS NOT NULL THEN
                                [FMNI].idCuentaAtencion
                        WHEN [FMV].idCuentaAtencion IS NOT NULL THEN
                                [FMV].idCuentaAtencion
                    END AS IdCuentaAtencion,
                    CASE WHEN [FMNI].idCuentaAtencion IS NOT NULL THEN
                                [FMNISER].Nombre
                        WHEN [FMV].idCuentaAtencion IS NOT NULL THEN
                                [FMVSER].Nombre
                    END AS ServicioIngreso,
                    FM.fechaCreacion as FechaCreacion
        FROM farmMovimientoDetalle as MD
        INNER JOIN FactCatalogoBienesInsumos AS INS ON md.idProducto = INS.IdProducto
        INNER JOIN farmMovimiento as FM ON FM.MovNumero = MD.MovNumero AND FM.MovTipo = MD.MovTipo
        INNER JOIN farmTipoConceptos AS TC ON FM.idTipoConcepto = TC.idTipoConcepto
        --
        LEFT JOIN farmMovimientoVentas as FMV ON FMV.MovNumero = MD.MovNumero AND FMV.MovTipo = MD.MovTipo
        LEFT JOIN Atenciones AS FMVAT ON FMV.idCuentaAtencion = FMVAT.IdCuentaAtencion
        LEFT JOIN Servicios AS FMVSER ON FMVAT.IdServicioIngreso = FMVSER.IdServicio
        LEFT JOIN Medicos AS FMVMED ON FMV.idPrescriptor = FMVMED.IdMedico
        LEFT JOIN Pacientes AS PV ON FMV.idPaciente = PV.IdPaciente
            LEFT JOIN farmPreVenta AS PREV ON FMV.idPreVenta = PREV.idPreventa
        --
        LEFT JOIN farmMovimientoNotaIngreso AS FMNI ON FMNI.MovNumero = MD.MovNumero AND FMNI.MovTipo = MD.MovTipo
        LEFT JOIN Atenciones as FMNIAT ON FMNI.idCuentaAtencion = FMNIAT.IdCuentaAtencion
        LEFT JOIN Servicios as FMNISER ON FMNIAT.IdServicioIngreso = FMNISER.IdServicio
        LEFT JOIN Pacientes AS PNI ON FMNI.idPaciente = PNI.IdPaciente
        LEFT JOIN farmTipoCompra AS TCNI ON FMNI.idTipoCompra = TCNI.idTipoCompra
        --
        LEFT JOIN farmMovimientoProgramas AS FMP ON FMP.MovNumero = MD.MovNumero AND FMP.MovTipo = MD.MovTipo
        LEFT JOIN Pacientes AS PMP ON FMP.idPaciente = PMP.IdPaciente;
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement("DROP VIEW HGJMovDetalladoView");
    }
}
