<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCodigoFhirToTiposSexoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('TiposSexo', function (Blueprint $table) {
            if (!Schema::connection('sigh')->hasColumn('TiposSexo', 'CodigoFhir')) {
                $table->string('CodigoFhir', 10)->nullable();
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
        Schema::connection('sigh')->table('TiposSexo', function (Blueprint $table) {
            if (Schema::connection('sigh')->hasColumn('TiposSexo', 'CodigoFhir')) {
                $table->dropColumn('CodigoFhir');
            }
        });
    }

    public function seed()
    {
        $homologationData = [
            [ 'IdTipoSexo' => 1,  'CodigoFhir' => 'male' ],
            [ 'IdTipoSexo' => 2,  'CodigoFhir' => 'female' ],
        ];

        foreach ($homologationData as $data) {
            DB::connection('sigh')->table('TiposSexo')->where('IdTipoSexo', $data['IdTipoSexo'])->update([
                'CodigoFhir' => $data['CodigoFhir'],
            ]);
        }
    }
}
