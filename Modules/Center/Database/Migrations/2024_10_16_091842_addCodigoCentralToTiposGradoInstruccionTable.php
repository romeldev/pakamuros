<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCodigoCentralToTiposGradoInstruccionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('TiposGradoInstruccion', function (Blueprint $table) {
            if (!Schema::connection('sigh')->hasColumn('TiposGradoInstruccion', 'CodigoCentral')) {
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
        Schema::connection('sigh')->table('TiposGradoInstruccion', function (Blueprint $table) {
            if (Schema::connection('sigh')->hasColumn('TiposGradoInstruccion', 'CodigoCentral')) {
                $table->dropColumn('CodigoCentral');
            }
        });
    }

    public function seed()
    {
        $data =  [
            [ 'IdGradoInstruccion' => 1, 'CodigoCentral' => 1 ],
            [ 'IdGradoInstruccion' => 2, 'CodigoCentral' => 2 ],
            [ 'IdGradoInstruccion' => 3, 'CodigoCentral' => 3 ],
            [ 'IdGradoInstruccion' => 4, 'CodigoCentral' => 4 ],
            [ 'IdGradoInstruccion' => 5, 'CodigoCentral' => 5 ],
            [ 'IdGradoInstruccion' => 6, 'CodigoCentral' => 6 ],
            [ 'IdGradoInstruccion' => 7, 'CodigoCentral' => 7 ],
            [ 'IdGradoInstruccion' => 8, 'CodigoCentral' => 8 ],
            [ 'IdGradoInstruccion' => 9, 'CodigoCentral' => 9 ],
            [ 'IdGradoInstruccion' => 13, 'CodigoCentral' => 10 ],
            [ 'IdGradoInstruccion' => 14, 'CodigoCentral' => null ],
            [ 'IdGradoInstruccion' => 99, 'CodigoCentral' => null ],
        ];

        foreach($data as $row) {

            DB::connection('sigh')->table('TiposGradoInstruccion')
                ->where('IdGradoInstruccion', $row['IdGradoInstruccion'])
                ->update(['CodigoCentral' => $row['CodigoCentral']]);
        }

    }
}
