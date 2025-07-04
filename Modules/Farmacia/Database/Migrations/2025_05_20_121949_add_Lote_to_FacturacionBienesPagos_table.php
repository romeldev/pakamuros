<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddLoteToFacturacionBienesPagosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('FacturacionBienesPagos', function (Blueprint $table) {
            $table->dropPrimary('PK_FacturacionBienesPagos');
        });
        Schema::connection('sigh')->table('FacturacionBienesPagos', function (Blueprint $table) {
            $table->id('IdFacturacionBienPago');
            $table->string('RegistroSanitario')->nullable();
            $table->string('Lote')->nullable();
            $table->date('FechaVencimiento')->nullable();
            $table->unique(['IdOrden', 'IdProducto', 'RegistroSanitario', 'Lote', 'FechaVencimiento'], 'uk_FacturacionBienesPagos');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $pk_name = $this->pk_name();
        Schema::connection('sigh')->table('FacturacionBienesPagos', function (Blueprint $table) use ($pk_name) {
            $table->dropUnique('uk_FacturacionBienesPagos');
            $table->dropPrimary($pk_name);
        });
        Schema::connection('sigh')->table('FacturacionBienesPagos', function (Blueprint $table) {
            $table->dropColumn('RegistroSanitario');
            $table->dropColumn('Lote');
            $table->dropColumn('FechaVencimiento');
            $table->primary(['IdOrden', 'IdProducto'], 'PK_FacturacionBienesPagos');
            $table->dropColumn('IdFacturacionBienPago');
        });
    }

    private function pk_name()
    {
        $name = DB::connection('sigh')->SELECT("SELECT kc.name AS PrimaryKeyName FROM sys.key_constraints kc JOIN sys.tables t ON kc.parent_object_id = t.object_id
                                        JOIN sys.index_columns ic ON ic.object_id = t.object_id AND ic.index_id = kc.unique_index_id
                                        JOIN sys.columns c ON c.object_id = t.object_id AND c.column_id = ic.column_id
                                        WHERE kc.type = 'PK' AND t.name = 'FacturacionBienesPagos';");
        return $name[0]->PrimaryKeyName ?? null;
    }
}
