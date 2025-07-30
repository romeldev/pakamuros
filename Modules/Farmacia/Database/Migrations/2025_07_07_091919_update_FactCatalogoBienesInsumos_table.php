<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateFactCatalogoBienesInsumosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // DB::connection('sigh')->statement("DROP INDEX Ind_Codigo ON FactCatalogoBienesInsumos;");
        DB::connection('sigh')->statement("CREATE UNIQUE INDEX Ind_Codigo ON FactCatalogoBienesInsumos (Codigo);");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement("DROP INDEX Ind_Codigo ON FactCatalogoBienesInsumos;");
        // DB::connection('sigh')->statement("CREATE INDEX Ind_Codigo ON FactCatalogoBienesInsumos (Codigo);");
    }
}
