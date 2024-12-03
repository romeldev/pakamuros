<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddShowInRepoInfFactPuntosCargaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('FactPuntosCarga', function (Blueprint $table) {
            $table->boolean('ShowInRepoInf')->default(0)->after('IdPuntoCarga');
            $table->string('Icono')->nullable()->after('ShowInRepoInf');
        });
        foreach ($this->data() as $row) {
            DB::connection('sigh')
                ->table('FactPuntosCarga')
                ->where('IdPuntoCarga', $row['IdPuntoCarga'])
                ->update($row);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('FactPuntosCarga', function (Blueprint $table) {
            $table->dropColumn('ShowInRepoInf');
            $table->dropColumn('Icono');
        });
    }

    private function data(){
        return [
            ['IdPuntoCarga' => 3,'ShowInRepoInf' => 1, 'Icono' => 'mdi-biohazard'],
            ['IdPuntoCarga' => 20,'ShowInRepoInf' => 1, 'Icono' => 'mdi-human-male-height'],
            ['IdPuntoCarga' => 21,'ShowInRepoInf' => 1, 'Icono' => 'mdi-radiology-box-outline'],
            ['IdPuntoCarga' => 22,'ShowInRepoInf' => 1, 'Icono' => 'mdi-brain'],
            ['IdPuntoCarga' => 23,'ShowInRepoInf' => 1, 'Icono' => 'mdi-mother-nurse'],
            ['IdPuntoCarga' => 573,'ShowInRepoInf' => 1, 'Icono' => 'mdi-box-cutter'],
            ['IdPuntoCarga' => 537,'ShowInRepoInf' => 1, 'Icono' => 'mdi-heart-search'],
        ];
    }
}
