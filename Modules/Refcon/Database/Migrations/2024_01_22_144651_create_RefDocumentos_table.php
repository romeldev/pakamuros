<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefDocumentosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefDocumentos', function (Blueprint $table) {
            $table->string('Codigo', 2);
            $table->string('Descripcion');
            $table->primary('Codigo');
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
        Schema::dropIfExists('RefTiposDocumento');

        Schema::dropIfExists('RefDocumentos');
    }

    public function seed()
    {
        // DB::unprepared('SET IDENTITY_INSERT RefDocumentos ON');
        DB::table('RefDocumentos')->insert($this->data());
        // DB::unprepared('SET IDENTITY_INSERT RefDocumentos OFF');
    }

    public function data()
    {
        return [
            [ 'Codigo' => 1, 'Descripcion' => 'DNI' ],
            [ 'Codigo' => 2, 'Descripcion' => 'CE' ],
            [ 'Codigo' => 3, 'Descripcion' => 'PASS' ],
            [ 'Codigo' => 4, 'Descripcion' => 'DIE' ],
            [ 'Codigo' => 5, 'Descripcion' => 'S/DOC' ],
        ];
    }
}
