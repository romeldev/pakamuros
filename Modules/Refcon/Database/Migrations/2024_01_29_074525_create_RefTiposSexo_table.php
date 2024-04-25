<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Refcon\Database\Seeders\TipoSexoTableSeeder;

class CreateRefTiposSexoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefTiposSexo', function (Blueprint $table) {
            $table->id('IdTipoSexo');
            $table->string('Codigo');
            $table->string('Descripcion');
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
        Schema::dropIfExists('RefTiposSexo');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT RefTiposSexo ON');
        DB::table('RefTiposSexo')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT RefTiposSexo OFF');
    }

    public function data()
    {
        return [
            [ 'IdTipoSexo' => 1, 'Codigo' => 'M', 'Descripcion' => 'MASCULINO' ],
            [ 'IdTipoSexo' => 2, 'Codigo' => 'F', 'Descripcion' => 'FEMENINO' ],
        ];
    }
}
