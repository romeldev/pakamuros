<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSusaludAcreditacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('SUSALUD_ACREDITACIONES', function (Blueprint $table) {
            $table->id('ID');
            $table->foreignId('ID_PACIENTE');
            $table->json('PAYLOAD')->nullable();
            $table->foreignId('ID_TRANSACCION')->nullable()->constrained('SUSALUD_TRANSACCIONES', 'ID')->nullOnDelete();
            $table->timestamp('CREATED_AT', 7)->nullable();
            $table->timestamp('UPDATED_AT', 7)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('SUSALUD_ACREDITACIONES');
    }
}
