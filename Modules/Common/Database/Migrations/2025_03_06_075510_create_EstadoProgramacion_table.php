<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEstadoProgramacionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('EstadoProgramacion', function (Blueprint $table) {
            $table->id('IdEstadoProgramacion');
            $table->string('Descripcion');
            $table->string('Color')->nullable();
            $table->boolean('Pro')->default(false);
            $table->boolean('Sol')->default(false);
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
        Schema::connection('sigh')->dropIfExists('EstadoProgramacion');
    }


    public function seed()
    {
        $data =  [
            [ 'IdEstadoProgramacion' => 1, 'Descripcion' => 'APROBADO', 'Color' => '#4CAF50', 'Pro' => true, 'Sol' => true ],
            [ 'IdEstadoProgramacion' => 2, 'Descripcion' => 'RECHAZADO', 'Color' => '#F44336', 'Pro' => true, 'Sol' => true ],
            [ 'IdEstadoProgramacion' => 3, 'Descripcion' => 'OBSERVADO', 'Color' => '#FFC107', 'Pro' => true, 'Sol' => true ],
        ];

        DB::connection('sigh')->unprepared('SET IDENTITY_INSERT EstadoProgramacion ON');
        DB::connection('sigh')->table('EstadoProgramacion')->insert($data);
        DB::connection('sigh')->unprepared('SET IDENTITY_INSERT EstadoProgramacion OFF');
    }
}
