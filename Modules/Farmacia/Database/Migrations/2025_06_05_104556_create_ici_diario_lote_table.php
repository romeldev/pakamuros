<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateIciDiarioLoteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('HGJ_ICI_DIARIO_LOTE', function (Blueprint $table) {
            $table->id();
            $table->string('CodigoEje', 3);
            $table->string('CodigoPre', 12);
            $table->char('TipoSum');
            $table->string('Periodo', 8);
            $table->string('CodigoMed', 5);
            $table->string('RegistroSanitario');
            $table->string('Lote');
            $table->date('FecExp')->nullable(); // Fecha de vencimiento
            $table->decimal('PrecioAdquisicion', 15, 6);
            $table->decimal('PrecioOperacion', 15, 6);
            $table->bigInteger('SaldoPrevio');
            $table->bigInteger('Saldo');
            $table->bigInteger('Ingreso');
            $table->bigInteger('Reingreso');
            $table->bigInteger('Venta');
            $table->bigInteger('DevPart'); // Devolución de particular
            $table->bigInteger('Sis');
            $table->bigInteger('DevSis');
            $table->bigInteger('InterSanitaria');
            $table->bigInteger('FacPerdida'); //facturación perdida
            $table->bigInteger('DefNacional'); //defensa nacional
            $table->bigInteger('Exoneraciones'); //exoneraciones
            $table->bigInteger('Soat');
            $table->bigInteger('DevSoat');
            $table->bigInteger('CredHosp');
            $table->bigInteger('DevCredHosp');
            $table->bigInteger('OtroConvenio');
            $table->bigInteger('DevOtroConvenio');
            $table->bigInteger('DevStock');
            $table->bigInteger('Vencido');
            $table->bigInteger('Merma');
            $table->bigInteger('Distribucion');
            $table->bigInteger('Transferencia');
            $table->bigInteger('VentaInst'); // Venta institucional
            $table->bigInteger('DevVencido');
            $table->bigInteger('DevMerma');
            $table->bigInteger('OtrasSalidas');
            $table->bigInteger('DevPacTotal');
            $table->bigInteger('TotalSalidas');
            $table->bigInteger('StockFin');
            $table->date('DoFecExp')->nullable();
            $table->bigInteger('Requerimiento');
            $table->bigInteger('DoSaldoPrevio');
            $table->bigInteger('DoSaldo');
            $table->bigInteger('DoIngreso');
            $table->bigInteger('DoSalida');
            $table->bigInteger('DoOtraSalida');
            $table->bigInteger('DoTotalSalida');
            $table->bigInteger('DoStockFin');
            $table->date('FechaReporte');
            $table->date('FechaGenerado')->useCurrent();
            $table->bigInteger('IdProducto');
            $table->bigInteger('IdAlmacen');
            $table->bigInteger('Corregido')->default(0);

            $table->index(['IdProducto', 'Periodo', 'Lote'], 'idx_producto_periodo_lote');
            $table->index(['IdProducto', 'FechaReporte'], 'idx_producto_fecha_reporte');
            $table->index(['Periodo', 'FechaReporte'], 'idx_periodo_fecha_reporte');
            $table->index('CodigoMed', 'idx_codigo_med');
            $table->index('CodigoPre', 'idx_codigo_pre');
            $table->index('FechaReporte', 'idx_fecha_reporte');
            $table->index('FecExp', 'idx_fec_exp');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('HGJ_ICI_DIARIO_LOTE');
    }
}
