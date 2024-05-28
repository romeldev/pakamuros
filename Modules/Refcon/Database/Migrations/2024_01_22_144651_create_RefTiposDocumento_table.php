<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Refcon\Database\Seeders\TipoDocumentoTableSeeder;

class CreateRefTiposDocumentoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefTiposDocumento', function (Blueprint $table) {
            $table->id('IdTipoDocumento');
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
        Schema::dropIfExists('RefTiposDocumento');
    }

    public function seed()
    {
        DB::unprepared('SET IDENTITY_INSERT RefTiposDocumento ON');
        DB::table('RefTiposDocumento')->insert($this->data());
        DB::unprepared('SET IDENTITY_INSERT RefTiposDocumento OFF');
    }

    public function data()
    {
        return [
            [ 'IdTipoDocumento' => 1, 'Descripcion' => 'DNI' ],
            [ 'IdTipoDocumento' => 2, 'Descripcion' => 'CE' ],
            [ 'IdTipoDocumento' => 3, 'Descripcion' => 'PASS' ],
            [ 'IdTipoDocumento' => 4, 'Descripcion' => 'DIE' ],
            [ 'IdTipoDocumento' => 5, 'Descripcion' => 'S/DOC' ],
        ];
    }
}
