<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdservicioToCqxSalasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Agregar columnas
        Schema::table('cqx_salas', function (Blueprint $table) {

            if (!Schema::hasColumn('cqx_salas', 'Estado')) {
                $table->integer('Estado')->default(1)->after('IdServicio');
            }

            if (!Schema::hasColumn('cqx_salas', 'Codigo')) {
                $table->string('Codigo', 10)->nullable()->after('Estado');
            }
        });

        // Actualiza las salas 1 a 4 con su respectivo código
        $codigos = [
            1 => '1018',
            2 => '1019',
            3 => '1020',
            4 => '1021'
        ];

        foreach ($codigos as $idSala => $codigo) {
            DB::table('cqx_salas')
                ->where('IdSala', $idSala)
                ->update([
                    'Codigo' => $codigo,
                    'Estado' => 1
                ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Eliminar columnas
        Schema::table('cqx_salas', function (Blueprint $table) {

            if (Schema::hasColumn('cqx_salas', 'Codigo')) {
                $table->dropColumn('Codigo');
            }

            if (Schema::hasColumn('cqx_salas', 'Estado')) {
                $table->dropColumn('Estado');
            }
        });
    }
}
