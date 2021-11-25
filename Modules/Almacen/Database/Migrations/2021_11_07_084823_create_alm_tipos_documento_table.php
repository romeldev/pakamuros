<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAlmTiposDocumentoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_tipos_documento', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->boolean('estado')->default(true);
        });
        DB::table('alm_tipos_documento')->insert(
            [
                ['nombre' => 'NINGUNO'],
                ['nombre' => 'REFERENCIA'],
                ['nombre' => 'PECOSA'],
                ['nombre' => 'BOLETA'],
                ['nombre' => 'FACTURA'],
                ['nombre' => 'CARGO'],
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('alm_tipos_documento');
    }
}
