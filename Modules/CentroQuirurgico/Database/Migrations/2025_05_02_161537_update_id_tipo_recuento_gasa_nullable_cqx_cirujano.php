<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateIdTipoRecuentoGasaNullableCqxCirujano extends Migration
{
    public function up()
    {
        if (Schema::hasTable('cqx_reportes_cirujano')) {
            if (Schema::hasColumn('cqx_reportes_cirujano', 'IdTipoRecuentoGasa')) {
                Schema::table('cqx_reportes_cirujano', function (Blueprint $table) {
                    $table->dropForeign(['IdTipoRecuentoGasa']);
                    $table->dropColumn('IdTipoRecuentoGasa');
                });
            }

            Schema::table('cqx_reportes_cirujano', function (Blueprint $table) {
                $table->foreignId('IdTipoRecuentoGasa')
                      ->nullable() // 👈 importante
                      ->constrained('cqx_tipos_recuentos_gasas', 'IdTipoRecuentoGasa');
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('cqx_reportes_cirujano')) {
            if (Schema::hasColumn('cqx_reportes_cirujano', 'IdTipoRecuentoGasa')) {
                Schema::table('cqx_reportes_cirujano', function (Blueprint $table) {
                    $table->dropForeign(['IdTipoRecuentoGasa']);
                    $table->dropColumn('IdTipoRecuentoGasa');
                });
            }

            Schema::table('cqx_reportes_cirujano', function (Blueprint $table) {
                $table->foreignId('IdTipoRecuentoGasa')
                      ->nullable() // 👈 también nullable aquí
                      ->constrained('cqx_tipos_recuentos_gasas', 'IdTipoRecuentoGasa');
            });
        }
    }
}
