<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\ConsultaExterna\Database\Seeders\EstadoAtencionSeeder;

class UpdateEstadosAtencionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('EstadosAtencion', function (Blueprint $table) {
            if( !Schema::connection('sigh')->hasColumn('EstadosAtencion', 'Color') ){
                $table->string('Color')->nullable();
            }
        });

        (new EstadoAtencionSeeder())->run();

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('EstadosAtencion', function (Blueprint $table) {
            $table->dropColumn('Color');
        });
    }
}
