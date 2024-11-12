<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCodigoFhirToTiposEstadoCivilTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('TiposEstadoCivil', function (Blueprint $table) {
            if (!Schema::connection('sigh')->hasColumn('TiposEstadoCivil', 'CodigoFhir')) {
                $table->string('CodigoFhir', 2)->nullable();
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
            if (Schema::connection('sigh')->hasColumn('TiposEstadoCivil', 'CodigoFhir')) {
                $table->dropColumn('CodigoFhir');
            }
        });
    }

    public function seed()
    {
        $homologationData = [
            [ 'IdEstadoCivil' => 1,  'CodigoFhir' => 'M' ],
            [ 'IdEstadoCivil' => 2,  'CodigoFhir' => 'S' ],
            [ 'IdEstadoCivil' => 3,  'CodigoFhir' => 'T' ],
            [ 'IdEstadoCivil' => 4,  'CodigoFhir' => 'W' ],
            [ 'IdEstadoCivil' => 5,  'CodigoFhir' => 'D' ],
            // [ 'IdEstadoCivil' => 9,  'CodigoFhir' => null ],
            [ 'IdEstadoCivil' => 10, 'CodigoFhir' => 'D' ],
        ];

        foreach ($homologationData as $data) {
            DB::connection('sigh')->table('TiposEstadoCivil')->where('IdEstadoCivil', $data['IdEstadoCivil'])->update([
                'CodigoFhir' => $data['CodigoFhir'],
            ]);
        }
    }
}
