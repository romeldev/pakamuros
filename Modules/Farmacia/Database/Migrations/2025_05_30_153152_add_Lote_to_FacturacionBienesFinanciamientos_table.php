<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddLoteToFacturacionBienesFinanciamientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('FacturacionBienesFinanciamientos', function (Blueprint $table) {
            $table->dropPrimary('PK_FacturacionBienesFinanciamientos');
        });
        Schema::connection('sigh')->table('FacturacionBienesFinanciamientos', function (Blueprint $table) {
            $table->id('IdFacturacionBienFinanciamiento');
            $table->string('RegistroSanitario')->nullable();
            $table->string('Lote')->nullable();
            $table->date('FechaVencimiento')->nullable();
            $table->unique(['MovNumero', 'MovTipo', 'IdProducto', 'IdTipoFinanciamiento', 'RegistroSanitario', 'Lote', 'FechaVencimiento'], 'uk_FacturacionBienesFinanciamientos');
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
        Schema::connection('sigh')->table('FacturacionBienesFinanciamientos', function (Blueprint $table) use ($pk_name) {
            $table->dropUnique('uk_FacturacionBienesFinanciamientos');
            $table->dropPrimary($pk_name);
        });
        Schema::connection('sigh')->table('FacturacionBienesFinanciamientos', function (Blueprint $table) {
            $table->dropColumn('RegistroSanitario');
            $table->dropColumn('Lote');
            $table->dropColumn('FechaVencimiento');
            $table->primary(['MovNumero', 'MovTipo', 'IdProducto', 'IdTipoFinanciamiento'], 'PK_FacturacionBienesFinanciamientos');
            $table->dropColumn('IdFacturacionBienFinanciamiento');
        });
    }

    private function pk_name()
    {
        $name = DB::connection('sigh')->SELECT("SELECT kc.name AS PrimaryKeyName FROM sys.key_constraints kc JOIN sys.tables t ON kc.parent_object_id = t.object_id
                                        JOIN sys.index_columns ic ON ic.object_id = t.object_id AND ic.index_id = kc.unique_index_id
                                        JOIN sys.columns c ON c.object_id = t.object_id AND c.column_id = ic.column_id
                                        WHERE kc.type = 'PK' AND t.name = 'FacturacionBienesFinanciamientos';");
        return $name[0]->PrimaryKeyName ?? null;
    }
}
