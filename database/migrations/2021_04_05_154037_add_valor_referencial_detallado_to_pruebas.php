<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddValorReferencialDetalladoToPruebas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('Pruebas', function (Blueprint $table) {
            $table->boolean('tiene_val_ref_det')->default(false);
            $table->json('val_ref_det')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Pruebas', function (Blueprint $table) {
            $table->dropColumn('tiene_val_ref_det');
            $table->dropColumn('val_ref_det');
        });
    }
}
