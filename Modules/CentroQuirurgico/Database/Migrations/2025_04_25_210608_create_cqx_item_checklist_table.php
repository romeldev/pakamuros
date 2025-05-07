<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxItemChecklistTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_item_checklist', function (Blueprint $table) {
            $table->id('IdItem');
            $table->string('Nombre',255)->nullable();
            $table->Integer('Estado')->default(1);
            $table->foreignId('IdSeccion')->nullable();
            $table->foreignId('IdChecklist')->nullable();
      

         });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_item_checklist');
    }
}
