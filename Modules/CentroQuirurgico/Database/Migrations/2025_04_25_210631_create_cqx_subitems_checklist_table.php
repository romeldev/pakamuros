<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxSubitemsChecklistTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_subitems_checklist', function (Blueprint $table) {
            $table->id('IdSubitems');
            $table->string('Nombre',255)->nullable();
            $table->Integer('Estado')->default(1);
            $table->foreignId('IdItem')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_subitems_checklist');
    }
}
