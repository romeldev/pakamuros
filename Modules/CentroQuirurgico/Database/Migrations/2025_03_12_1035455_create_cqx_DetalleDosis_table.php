<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxDetalleDosisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIFfExists('cqx_DetalleDosis');
        Schema::create('cqx_DetalleDosis', function (Blueprint $table) {
            $table->id('IdDetalleDOsis');
            $table->foreignId('IdReceta')->nullable();
            $table->foreignId('idRecetaDetalleUlima')->nullable();
            $table->decimal('Dosis', 11, 2)->nullable();
            $table->date('FechaRegistro')->default(DB::raw('GETDATE()'));
            $table->Integer('Estado')->nullable()->default(1);
            $table->Integer('IdItem')->nullable()->default(1);
            $table->Integer('IdVia')->nullable()->default(1);
            $table->time('HoraRegistro')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIFfExists('cqx_DetalleDosis');
    }
}
