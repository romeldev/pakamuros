<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateFhirServersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('FhirServers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('base_url')->nullable();
            $table->text('auth_token')->nullable();
            $table->boolean('active')->default(true);            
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
        Schema::connection('sigh')->dropIfExists('FhirServers');
    }

    private function seed()
    {
        DB::connection('sigh')->table('FhirServers')->insert([
            [
                'name' => 'RENHICE - DEV',
                'base_url' => 'https://dyaku.minsa.gob.pe/fhir',
                'auth_token' => null,
                'active' => true,
            ],
            [
                'name' => 'PAKAMUROS - DEV',
                'base_url' => 'http://localhost:81/fhir',
                'auth_token' => null,
                'active' => false,
            ],
        ]);
    }
}
