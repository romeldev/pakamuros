<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateIdTipoRecuentoGasaNullableCqxCirujano extends Migration  
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_reportes_cirujano', function (Blueprint $table) {
            $table->dropForeign(['IdTipoRecuentoGasa']);
            $table->dropColumn('IdTipoRecuentoGasa');
        });

        Schema::table('cqx_reportes_cirujano', function (Blueprint $table) {
            $table->foreignId('IdTipoRecuentoGasa')->nullable()->constrained('cqx_tipos_recuentos_gasas', 'IdTipoRecuentoGasa');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cqx_reportes_cirujano', function (Blueprint $table) {
            $table->dropForeign(['IdTipoRecuentoGasa']);
            $table->foreignId('IdTipoRecuentoGasa')->constrained('cqx_tipos_recuentos_gasas', 'IdTipoRecuentoGasa');
        });
    }
}
