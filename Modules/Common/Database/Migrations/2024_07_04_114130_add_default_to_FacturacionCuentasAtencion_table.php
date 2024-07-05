<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddDefaultToFacturacionCuentasAtencionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->table('FacturacionCuentasAtencion')
            ->whereNull('IdEstado')
            ->update(['IdEstado' => 1]);

        Schema::connection('sigh')->table('FacturacionCuentasAtencion', function (Blueprint $table) {
            $table->integer('IdEstado')->default(1)->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('FacturacionCuentasAtencion', function (Blueprint $table) {
            $table->integer('IdEstado')->nullable()->change();
        });
    }
}
