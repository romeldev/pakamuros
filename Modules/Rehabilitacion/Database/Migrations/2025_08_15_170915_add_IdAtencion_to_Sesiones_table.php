<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddIdAtencionToSesionesTable extends Migration
{
    public function up()
    {
        // Solo agrega la columna si no existe
        if (!Schema::hasColumn('reh_sesiones_terapias', 'IdAtencion')) {
            Schema::table('reh_sesiones_terapias', function (Blueprint $table) {
                $table->unsignedBigInteger('IdAtencion')->nullable();
            });
        }
    }

    public function down()
    {
        Schema::table('reh_sesiones_terapias', function (Blueprint $table) {
            if (Schema::hasColumn('reh_sesiones_terapias', 'IdAtencion')) {
                $table->dropColumn('IdAtencion');
            }
        });
    }
}
