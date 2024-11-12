<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCodigoCentralToTiposEstadoCivilTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('TiposEstadoCivil', function (Blueprint $table) {
            if (!Schema::connection('sigh')->hasColumn('TiposEstadoCivil', 'CodigoCentral')) {
                $table->string('CodigoCentral', 6)->nullable();
            }
        });

        $this->seed();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('TiposEstadoCivil', function (Blueprint $table) {
            if (Schema::connection('sigh')->hasColumn('TiposEstadoCivil', 'CodigoCentral')) {
                $table->dropColumn('CodigoCentral');
            }
        });
    }

    public function seed()
    {
        $data =  [
            [ 'IdEstadoCivil' => 1, 'CodigoCentral' => 1 ],
            [ 'IdEstadoCivil' => 2, 'CodigoCentral' => 2 ],
            [ 'IdEstadoCivil' => 3, 'CodigoCentral' => 3 ],
            [ 'IdEstadoCivil' => 4, 'CodigoCentral' => 4 ],
            [ 'IdEstadoCivil' => 5, 'CodigoCentral' => 5 ],
            [ 'IdEstadoCivil' => 9, 'CodigoCentral' => null ],
            [ 'IdEstadoCivil' => 10, 'CodigoCentral' => 2 ],
        ];

        foreach($data as $row) {

            DB::connection('sigh')->table('TiposEstadoCivil')
                ->where('IdEstadoCivil', $row['IdEstadoCivil'])
                ->update(['CodigoCentral' => $row['CodigoCentral']]);
        }
    }
}
